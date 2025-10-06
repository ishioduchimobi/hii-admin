<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateways\FintavaController;
use App\Http\Controllers\Gateways\PaystackController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Transaction\TransactionController;
use App\Http\Resources\LicenseActivationResources;
use App\Http\Resources\ProductResources;
use App\Models\License\LicenseAssignedServer;
use App\Models\License\LicenseKey;
use App\Models\License\LicenseUtilizes;
use App\Models\Software\Subscription;
use App\Notifications\EmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use PgSql\Lob;

class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // Access the parameters directly from the Request object
        $fingerprint = $request->query('id');
        $planId = $request->query('subscription_id');

        // return $subscription->features;
        return view('user.generate-license', compact('user', 'planId', 'fingerprint'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $transactionController = new TransactionController();
        $paystackController = new PaystackController();

        $validation = Validator::make($request->all(), [
            'finger_print' => 'required|string',
            'selected_plan' => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        $url = url('/');

        $user = Auth::user();
        if (!Auth::check()) {
            // This is a good practice to handle unauthenticated users
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $wallet = Auth::user()->wallet()->where('status', 1)->where('deleted_at', 0)->first();
        if(!$wallet){
            return response()->json(['status' => 'error', 'message' => 'You need to create a wallet before you can proceed.']);
        }

        // get the subscription details
        $subscription = Subscription::where('id', $request->selected_plan)->where('type', 0)->where('status', 1)->where('deleted_at', 0)->first();
        if(!$subscription){
            return response()->json(['status' => 'error', 'message' => 'Invalid subscription plan selected. Please try again.']);
        }

        // create license key record
        $licenseKey = $this->insertLicenseKey(Auth::id(), $subscription->id, $wallet->id);
        if(!$licenseKey){
            return response()->json(['status' => 'error', 'message' => 'Failed to create license record. Please try again.']);
        }

        $licenseKey->encryption = $request->finger_print;
        $licenseKey->save();

        // get the amount and other details
        $amount = $subscription->amount;
        $type = 'generate_license_key';

        // generate transaction for the payment
        $transaction = $transactionController->NewTrasaction($channel_id=null, Auth::id(), Auth::id(),$wallet->id, Auth::id(), $licenseKey->id,$amount, $type, 'debit',$comment=null);

        // add kobbo to the amount
        $paystackAmount = $amount * 100;
        // generate the paystack transaction
        $paystackTransaction = $paystackController->initializeTransactionReciept($user->email, $paystackAmount, $url.'/failed-license-payment', $url.'/success-license-payment');

        if($paystackTransaction->status == false){
            return response()->json(['status' => 'error', 'message' => 'Failed to generate paystack payment']);
        }

        // update the transaction reference
        $transaction->comment = $paystackTransaction->data->access_code;
        $transaction->number = $paystackTransaction->data->reference;
        $transaction->save();

        return response()->json($paystackTransaction);
    }

    public function successPayment(Request $request){

        $user = Auth::user();
        // Access the parameters directly from the Request object
        $paystackRef = $request->query('trxref');
        $myRef = $request->query('reference');

        return view('user.successful-license', compact('user', 'myRef', 'paystackRef'));
    }

    public function verifySuccessPayment(Request $request){
        $transactionController = new TransactionController();
        $paystackController = new PaystackController();

        $validation = Validator::make($request->all(), [
            'my_ref' => 'required|string',
            'paystack_ref' => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        // check if transaction exist
        $getTransactionByNumber = $transactionController->transactionByNumber($request->my_ref);
        if($getTransactionByNumber == false){

            $getTransactionByNumber = $transactionController->transactionByNumber($request->paystack_ref);

            if(!$getTransactionByNumber == false){
                return response()->json([
                    'status' => false, 
                    'message' =>'Transaction for the payment of the license not found',
                ], 401);
            }
        }

        // check if the payment is successful on paystack
        $paystackTransaction = $paystackController->verifyPayment($getTransactionByNumber->number);

        if($paystackTransaction->status == false){
            return response()->json([
                'status' => false, 
                'message' =>'Failed to verify payment',
            ], 401);
        }

        // get the paystack transaction
        if($paystackTransaction->data->status == 'success'){

            // use the transaction content id to get the license key
            $licenseKey = $this->show($getTransactionByNumber->content_id);
            if(!$licenseKey){
                return response()->json([
                    'status' => false, 
                    'message' =>'License not found',
                ], 401);
            }

            // check if the license has been activated
            if ($licenseKey->license || $licenseKey->number) {
                return response()->json([
                    'status' => false, 
                    'message' =>'License has already been generated!',
                ], 401);
            }


            // check if the subscription plan exist
            $subscription = $this->getSubscription($licenseKey->subscription_id);

            if(!$subscription){
                return response()->json([
                    'status' => false, 
                    'message' => 'Invalid subscription plan selected.',
                ], 401);
            }

            $license = $this->generateLicense($licenseKey->encryption, $licenseKey->subscription_id);
            
            // store the license key and the finger print
            $licenseKey->license = $license;
            $licenseKey->number = $subscription->max_user;
            $licenseKey->type = 1;
            $licenseKey->save();

            return response()->json([
                'status' => true, 
                'data' => $license, 
                'product' => new ProductResources($subscription), 
                'message' => 'License created successfully!.',
            ], 200);


        } else{
            return response()->json([
                'status' => false, 
                'message' =>'Payment of license failed.',
            ], 401);
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            // This is a good practice to handle unauthenticated users
            return response()->json([
                'status' => false, 
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $wallet = $user->wallet()->where('status', 1)->where('deleted_at', 0)->first();

        $validation = Validator::make($request->all(), [
            'finger_print' => 'required|string',
            'selected_plan' => 'sometimes|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        // check if the subscription plan exist
        $subscription = $this->getSubscription($request->selected_plan);

        if(!$subscription){
            return response()->json([
                'status' => false, 
                'message' => 'Invalid subscription plan selected.',
            ], 401);
        }

        // check if finger print exist
        $existingFingerPrint = LicenseKey::where('encryption', $request->finger_print)->where('status', 0)->where('deleted_at', 0)->first();
        if($existingFingerPrint){
            return response()->json([
                'status' => false, 
                'message' => 'A license has already been activated on this machine. Please contact support for assistance.',
            ], 401);
        }

        // generate the license key
        $licenseKey = $this->generateLicense($request->finger_print, $request->selected_plan);

        // store the license key
        $license = $this->insertLicenseKey($user->id, $request->selected_plan, $wallet->id);

        if(!$license || !$licenseKey){

            return response()->json([
                'status' => false, 
                'message' => 'failed to store license key.',
            ], 401);
        }

        // store the license key and the finger print
        $license->license = $licenseKey;
        $license->encryption = $request->finger_print;
        $license->number = $subscription->max_user;
        $license->type = 1;
        $license->save();

        // send the license key via email

        return response()->json([
            'status' => true, 
            'data' => $licenseKey, 
            'product' => new ProductResources($subscription), 
            'message' => 'License created successfully!.',
        ], 200);
        

    }
    
    public function getBiosSerialNumber()
    {
        // Use 'shell_exec' to run the command and capture the output
        // $output = shell_exec('powershell.exe "Get-PhysicalDisk | Select-Object SerialNumber"');
        $output = shell_exec('wmic bios get serialnumberr');

        // Check if the command was successful
        if ($output !== null) {
            return $output;
        } else {
            return null;
        }
    }

    public function getMacAddress()
    {
        // Use 'shell_exec' to run the command and capture the output
        $output = shell_exec('getmac');

        // Check if the command was successful
        if ($output !== null) {
            return $output;
        } else {
            return null;
        }
    }

    public function openssl(){
        // Define configuration for the new key pair
        $config = array(
            "private_key_bits" => 2048, // The number of bits for the private key
            "private_key_type" => OPENSSL_KEYTYPE_RSA, // The type of key to create, RSA is common
        );

        // Generate a new private and public key pair
        $resource = openssl_pkey_new($config);

        if ($resource) {
            // Export the private key to a variable
            openssl_pkey_export($resource, $private_key);

            // Get the details of the newly created key
            $details = openssl_pkey_get_details($resource);
            $public_key = $details["key"];

            // Output the generated keys
            return [
                'status' => true,
                'private_key' => $private_key,
                'public_key' => $public_key,
                'message' => 'Openssl generated successfully.'
            ];

        } else {
            return [
                'status' => false,
                'message' => 'failed to generate openssl'
            ];
        }
    }

    public function generateLicense($fingerprint, $subscription){

        // generate oppen ssl keys
        $openssl = $this->openssl();

        // 1. Combine the fingerprint and other data into a unique payload.
        // This makes the key specific to the user's machine and subscription.
        $payload = "FINGERPRINT:" . $fingerprint . "|SUBSCRIPTION_ID:" . $subscription;

        // 2. Create a digital signature of the payload using the private key.
        // This ensures the key is unique and verifiable.
        $signature = '';
        if (!openssl_sign($payload, $signature, $openssl['private_key'], OPENSSL_ALGO_SHA256)) {
            return null; // Return null on failure
        }

        // 3. Take a unique portion of the signature.
        // We'll use a hash to get a consistent length and character set.
        $hashedSignature = hash('sha256', $signature);

        // randomize the string
        $randomizedString = str_shuffle($hashedSignature);

        // 4. Format the hash into the desired license key pattern.
        // We'll take a part of the hash and format it. 
        // This is not a security measure, just a formatting one.
        $formattedKey = '';
        $keyLength = 25; // total length of key chunks (e.g., 5*5 = 25)
        $chunkSize = 5;
        $keyChunks = str_split(substr($randomizedString, 0, $keyLength), $chunkSize);

        // 5. Join the chunks with hyphens.
        $formattedKey = implode('-', $keyChunks);

        // 6. Convert to uppercase for consistency.
        $formattedKey = strtoupper($formattedKey);

        // check if the license key exist before
        $licenseKey = LicenseKey::where('license', $formattedKey)->first();
        if($licenseKey){
            return $this->generateLicense($fingerprint, $subscription);
        }

        return $formattedKey;

    }

    public function verifyLicense(Request $request){
        
        $keysArray = [
            'X-Secret-Key' => '5eW9ob3Jvem9reSZ9b3puJmhveml1b3Qmamd5bmh1Z3hqNChEECYmJiZCc2t6ZyZ0Z3NrQyhxa3',
            'Bearer-Token' => 'a3RqdXh5NWl5eTV8a3RqdXh5NHNvdDRpeXkoRBAmJiYmQiczMyZLVEpAJlxrdGp1eCZJWVkzM',
        ];

        $secretKey = $request->header('X-Secret-Key');
        if (empty($secretKey) || $secretKey !== $keysArray['X-Secret-Key']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $bearerToken = $request->header('Bearer-Token');
        if (empty($bearerToken) || $bearerToken !== $keysArray['Bearer-Token']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $validation = Validator::make($request->all(), [
            'license' => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        // check if the license key exist
        $existingLicense = LicenseKey::where('license', $request->license )->where('deleted_at', 0)->first();
        if(!$existingLicense){
            return response()->json([
                'status' => false, 
                'message' => 'License key is invalid. Please contact support for assistance.',
            ], 401);
        }

        // check if it is server or client key
        if($existingLicense->from_id){
            
            // get the server license
            $serverLicense = LicenseKey::where('id', $existingLicense->from_id)->where('deleted_at', 0)->first();
            if(!$serverLicense){
                return response()->json([
                    'status' => false, 
                    'message' => 'Server license key not found. Please contact support for assistance.',
                ], 401);
            }

            // check if the license is activated
            if($serverLicense->status != 1){
                return response()->json([
                    'status' => false, 
                    'message' => 'Please, activate the server license key first before the client license.',
                ], 401);
            }

            // get the license assigned id
            $licenseAssigned = LicenseAssignedServer::where('license_id', $serverLicense->id)->where('status', 1)->where('deleted_at', 0)->first();
            if(!$licenseAssigned){
                return response()->json([
                    'status' => false, 
                    'message' => 'This client license key has not been assigned to any server. Please contact support for assistance.',
                ], 401);
            }

            // check if the client license key has been used before, if not check if it has reached it's max user capacity
            if($existingLicense->active == 1){

                // get the total number of utilized license
                $totalUtilized = LicenseUtilizes::where('license_assigned_id', $licenseAssigned->id)->where('status', 1)->where('deleted_at', 0)->count();
                if($totalUtilized >= $serverLicense->number){
                    return response()->json([
                        'status' => false, 
                        'message' => 'This client license key has reached it\'s maximum user capacity. Please contact support for assistance.',
                    ], 401);
                }

            }

            $subId = $serverLicense->subscription_id;
            $serverType = true;

        } else{
            $subId = $existingLicense->subscription_id;
            $serverType = false;
        }

        $subscription = $this->getSubscription($subId);
        if(!$subscription){
            return response()->json([
                'status' => false, 
                'message' => 'License do not have a valid subscription plan. Please try again.',
            ], 401);
        } 

        return response()->json([
            'status' => true, 
            'data' => [
                'client' => $serverType,
                'license' => $request->license,
                'product' => new ProductResources($subscription),
            ], 
            'message' => 'License verified successfully!.',
        ], 200);


    }

    public function activateLicense(Request $request){

        $keysArray = [
            'X-Secret-Key' => '5eW9ob3Jvem9reSZ9b3puJmhveml1b3Qmamd5bmh1Z3hqNChEECYmJiZCc2t6ZyZ0Z3NrQyhxa3',
            'Bearer-Token' => 'a3RqdXh5NWl5eTV8a3RqdXh5NHNvdDRpeXkoRBAmJiYmQiczMyZLVEpAJlxrdGp1eCZJWVkzM',
        ];

        $secretKey = $request->header('X-Secret-Key');
        if (empty($secretKey) || $secretKey !== $keysArray['X-Secret-Key']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $bearerToken = $request->header('Bearer-Token');
        if (empty($bearerToken) || $bearerToken !== $keysArray['Bearer-Token']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $validation = Validator::make($request->all(), [
            'product_id' => 'required|string',
            'machine_fingerprint' => 'required|string',
            'license' => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        // get the subscription details
        $subscription = $this->getSubscription($request->product_id);
        if(!$subscription){
            return response()->json([
                'status' => false, 
                'message' => 'License do not have a valid subscription plan. Please try again.',
            ], 401);
        }

        // check if finger print exist
        $existingFingerPrint = LicenseKey::where('license', $request->license )
        ->where('subscription_id', $request->product_id )
        // ->where('encryption', $request->machine_fingerprint)
        ->where('deleted_at', 0)->first();

        if(!$existingFingerPrint){
            return response()->json([
                'status' => false, 
                'message' => 'License key or is invalid. Please contact support for assistance.',
            ], 401);
        }

        // check if the license key is already activated
        if($existingFingerPrint->status == 1){

            // check if the fingerprint matche's the request finger print
            if($existingFingerPrint->encryption == $request->machine_fingerprint){

                // return successfully since the fingerprint match
                $assignedServer = LicenseAssignedServer::where('license_id', $existingFingerPrint->id)->where('status', 1)->where('deleted_at', 0)->first();
                if(!$assignedServer){
                    return response()->json([
                        'status' => false, 
                        'message' => 'This license key has already been activated but not assigned to any server. Please contact support for assistance.',
                    ], 401);
                }

                return response()->json([
                    'status' => true, 
                    'data' => $existingFingerPrint->license, 
                    'fingerprint' => $request->machine_fingerprint, 
                    'activation' => new LicenseActivationResources($assignedServer), 
                    'product' => new ProductResources($subscription), 
                    'message' => 'Server license activated successfully!',
                ], 200);
                
            } else{
                
                // check if license has been asigned to a server
                return response()->json([
                    'status' => false, 
                    'message' => 'This license key has not been activated on the PC before. Please contact support for assistance.',
                ], 401);
            }
        }

        // activate the license key
        $existingFingerPrint->status = 1;
        $existingFingerPrint->active = 1;
        $existingFingerPrint->save();

        // generate the activator
        $activator = $this->generateLicenseServerActivator($existingFingerPrint->id);      

        // assign the license to a server
        $assignedServer = $this->insertLicenseAssignedServer($existingFingerPrint->id, $existingFingerPrint->number, $activator, 1, 1);

        if(!$assignedServer){
            return response()->json([
                'status' => false, 
                'message' => 'Failed to assign license to server. Please contact support for assistance.',
            ], 401);
        }

        // update the assigned server type to 1 => server
        $assignedServer->type = 1;
        $assignedServer->save();

        // add the server to utilized license
        $utilized = $this->insertLicenseUtilized($assignedServer->id, 1, 1, 1);
        if(!$utilized){
            return response()->json([
                'status' => false, 
                'message' => 'Failed to utilize license to server. Please contact support for assistance.',
            ], 401);
        }

        // generate the license for the client
        $clientLicense = $this->generateLicense($request->machine_fingerprint, $request->product_id);

        // store the license key
        $license = $this->insertLicenseKey($existingFingerPrint->user_id, $request->selected_plan, $existingFingerPrint->wallet_id);

        if(!$license || !$clientLicense){

            return response()->json([
                'status' => false, 
                'message' => 'failed to store license key.',
            ], 401);
        }

        // store the license key and the finger print
        $license->license = $clientLicense;
        // $license->encryption = $request->finger_print;
        // $license->number = $subscription->max_user;
        $license->from_id = $existingFingerPrint->id;
        $license->type = 0;
        $license->status = 1;
        $license->save();

        return response()->json([
            'status' => true, 
            'data' => $clientLicense, 
            'fingerprint' => $request->machine_fingerprint, 
            'activation' => new LicenseActivationResources($assignedServer), 
            'product' => new ProductResources($subscription), 
            'message' => 'License activated successfully with client license!',
        ], 200);

    }

    public function activateClientLicense(Request $request){

        $keysArray = [
            'X-Secret-Key' => '5eW9ob3Jvem9reSZ9b3puJmhveml1b3Qmamd5bmh1Z3hqNChEECYmJiZCc2t6ZyZ0Z3NrQyhxa3',
            'Bearer-Token' => 'a3RqdXh5NWl5eTV8a3RqdXh5NHNvdDRpeXkoRBAmJiYmQiczMyZLVEpAJlxrdGp1eCZJWVkzM',
        ];

        $secretKey = $request->header('X-Secret-Key');
        if (empty($secretKey) || $secretKey !== $keysArray['X-Secret-Key']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $bearerToken = $request->header('Bearer-Token');
        if (empty($bearerToken) || $bearerToken !== $keysArray['Bearer-Token']) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Invalid or missing key.',
            ], 401);
        }

        $validation = Validator::make($request->all(), [
            'product_id' => 'required|string',
            'machine_fingerprint' => 'nullable|string',
            'server_license' => 'required|string',
            'client_license' => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validation->errors(),
            ], 401);
        }

        // get the subscription details
        $subscription = $this->getSubscription($request->product_id);
        if(!$subscription){
            return response()->json([
                'status' => false, 
                'message' => 'License do not have a valid subscription plan. Please try again.',
            ], 401);
        }

        // check if server license exist
        $serverLicense = LicenseKey::where('license', $request->server_license )
        ->where('subscription_id', $request->product_id )
        ->where('deleted_at', 0)->first();
        if(!$serverLicense){
            return response()->json([
                'status' => false, 
                'message' => 'Server license key is invalid. Please contact support for assistance.',
            ], 401);
        }

        // check if finger print exist in the server license
        // if($serverLicense->encryption !== $request->machine_fingerprint){
        //     return response()->json([
        //         'status' => false, 
        //         'message' => 'Invalid product activation. Please contact support for assistance.',
        //     ], 401);
        // }

        // check if the license key is already activated
        if($serverLicense->status != 1){

            return response()->json([
                'status' => false, 
                'message' => 'This server license key is not activated. Please, activate your server license first or contact support for assistance.',
            ], 401);
        }

        // verify client license
        $clientLicense = LicenseKey::where('license', $request->client_license)
        ->where('from_id', $serverLicense->id)
        ->where('deleted_at', 0)->first();
        
        if(!$clientLicense){
            return response()->json([
                'status' => false, 
                'message' => 'Client license key is invalid. Please contact support for assistance.',
            ], 401);
        }

        // get the license assigned id
        $licenseAssigned = LicenseAssignedServer::where('license_id', $serverLicense->id)->where('status', 1)->where('deleted_at', 0)->first();
        if(!$licenseAssigned){
            return response()->json([
                'status' => false, 
                'message' => 'This client license key has not been assigned to any server. Please contact support for assistance.',
            ], 401);
        }

        // check if the client license key has been used before, if not check if it has reached it's max user capacity
        if($clientLicense->active == 1){

            // get license utilized 
            $getUtilizedLicense = LicenseUtilizes::where('license_assigned_id', $licenseAssigned->id)->where('status', 1)->where('deleted_at', 0)->get();
            
            // get the total number of utilized license
            $totalUtilized = LicenseUtilizes::where('license_assigned_id', $licenseAssigned->id)->where('status', 1)->where('deleted_at', 0)->count();

            foreach($getUtilizedLicense as $value){
                // check if the client encryption match the machine fingerprint
                if($value->encryption == $request->machine_fingerprint){

                    // return successfully since the fingerprint match
                    return response()->json([
                        'status' => true, 
                        'activation' => new LicenseActivationResources($licenseAssigned), 
                        'number_of_activation' => $totalUtilized, 
                        'product' => new ProductResources($subscription), 
                        'message' => 'Client license activated successfully!',
                    ], 200);
                }
            }
            
            
            if($totalUtilized >= $serverLicense->number){
                return response()->json([
                    'status' => false, 
                    'message' => 'This client license key has reached it\'s maximum user capacity. Please contact support for assistance.',
                ], 401);
            }

            $activationNumber = $totalUtilized + 1;
        } else{
            $activationNumber = 1;
        }

        // add the server to utilized license
        $utilized = $this->insertLicenseUtilized($licenseAssigned->id, 0, 1, 1);
        if(!$utilized){
            return response()->json([
                'status' => false, 
                'message' => 'Failed to utilize license to client server. Please contact support for assistance.',
            ], 401);
        }
        // activate the client license key
        $clientLicense->encryption  = $request->machine_fingerprint;
        $clientLicense->status = 1;
        $clientLicense->active = 1;
        $clientLicense->save();

        return response()->json([
            'status' => true, 
            'activation' => new LicenseActivationResources($licenseAssigned), 
            'number_of_activation' => $activationNumber, 
            'product' => new ProductResources($subscription), 
            'message' => 'Client license activated successfully!',
        ], 200);

    }

    public function generateLicenseServerActivator($id){
        $resourceController = new ResourceController();

        // generate a unique number for the activator
        $number = $resourceController->generateNumberText($id, 'HIAMDNROMECKF', 6);

        // check if the number exist
        $checkNumber = LicenseAssignedServer::where('activator', $number)->first();

        if($checkNumber){
            return $this->generateLicenseServerActivator($id);
        }

        return $number;
    }

    public function testEmail(){

        $user = Auth::user();
        if (!$user) {
            // This is a good practice to handle unauthenticated users
            return response()->json([
                'status' => false, 
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // send email to the user
        $message = [];

        $message['subject'] = 'Verify Your Email';
        $message['body'] = [
            'We received a request to reset your password. Use the OTP code below to continue: '. "\n\n",
        ];

        Notification::route('mail', $user->email)
        ->notify(new EmailNotification($message));

        return response()->json([
            'status' => true, 
            'message' => 'Email sent successfully.'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    { 
        $result = LicenseKey::where('id', $id)->where('status', 0)->where('deleted_at', 0)->first();
        if(!$result){
            return false;
        }

        return $result;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getSubscription($id){
        $result = Subscription::where('id', $id)->where('status', 1)->where('deleted_at', 0)->first();

        if(!$result){
            return false;
        }

        return $result;
    }

    public function getLicenseAssignedServerByLicenseId($license_id){
        $result = LicenseAssignedServer::where('license_id', $license_id)->where('status', 1)->where('deleted_at', 0)->first();

    }

    public function insertLicenseKey($user_id, $subscription_id, $wallet_id){

        $result = LicenseKey::create([
            'user_id' => $user_id,
            'subscription_id' => $subscription_id,
            'wallet_id' => $wallet_id,
            'status' => 0,
            'date' => date('Y-m-d'),
            'time' => time(),
        ]);

        if(!$result) {
            return false;
        }

        return $result;
    }

    public function insertLicenseAssignedServer($license_id, $number, $activator, $active, $status){
        $result = LicenseAssignedServer::create([
            'license_id' => $license_id,
            'number' => $number,
            'activator' => $activator,
            'active' => $active,
            'status' => $status,
            'date' => date('Y-m-d'),
            'time' => time(),
        ]);

        if(!$result) {
            return false;
        }

        return $result;
    }

    public function insertLicenseUtilized($license_assigned_id, $server, $active, $status){
        
        $result = LicenseUtilizes::create([
            'license_assigned_id' => $license_assigned_id,
            'server' => $server,
            'active' => $active,
            'status' => $status,
            'date' => date('Y-m-d'),
            'time' => time(),
        ]);

        if(!$result) {
            return false;
        }

        return $result;
    }
}
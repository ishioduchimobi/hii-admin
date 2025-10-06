<?php

namespace App\Http\Controllers\Gateways;

use App\Http\Controllers\Wallet\BankAccountController;
use App\Models\User; 
use App\Http\Controllers\Controller;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Transaction\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Mail\SendEmail;
use App\Models\Wallet\VitualAccount;
use Illuminate\Support\Facades\Mail;


class FintavaController extends Controller
{
    protected $liveBaseURL = 'https://live.fintavapay.com/api/dev/';
    protected $demoBaseURL = 'https://apifintavapay.com/api/dev/';
    protected $devBaseUrl = 'https://dev.fintavapay.com/api/dev/';

    protected $demoToken = 'live_$2b$05$mW9hvRDH1j80bV9dtngCjOY2kN3m9bZTSG/pBDfww25KEK0u120CS';
    protected $liveToken = 'live_$2b$05$d/OQEbzu96J.QUA9RNOJeezYqr3wQvxjKzO5NO9pPeDQd22Rcgpsi';
    
    public function generateVirtualAccount($amount, $type, $content, $description){

        $bankAccountController=new BankAccountController();

        $user = Auth::user();
        $wallet = $user->wallet()->where('status', 1)->where('deleted_at', 0)->first();

        $transactionController= new TransactionController();

        //check if the amount is less than 100, if true return error
        if($amount < 100){
            return [
                'status'=>false,
                'message'=>'Amount must be greater than NGN 100'
            ];
        }

        // get user details
        $user = User::find(Auth::id());

        if(!$user){
            return [
                'status' => false,
                'message' => 'User not found, please try again.',
            ];
        }

        // generate transaction
        $transaction = $transactionController->NewTrasaction(null,$user->id,$user->id,$wallet->id,$user->id,$content->id,$amount,'generate_license_key','debit',$description);

        if(!$transaction){
            return [
                'status' => false,
                'message' => 'Failed to create transaction, please try again.',
            ];
        }

        $mainAmount = (float) number_format($amount, 2, '.', '');

        // return $mainAmount;
        // generate the virtual account number
        $url = $this->liveBaseURL ."virtual-wallet/generate";

        // devBaseUrl
        // liveBaseURL
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Authorization:". $this->liveToken,
            "accept: application/json",
            "content-Type: application/json",
        );

        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $data = json_encode(array(
            'customerName' => $user->first_name.' '.$user->last_name,
            'expireTimeInMin' => 30,
            'merchantReference' => $transaction->number,
            'description' => $description, 
            'email' => $user->email,
            'amount' => $mainAmount,
            'phone' => $user->phone_number,
        ));

        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($curl);
        curl_close($curl);

        $result=json_decode($response);

        return [
            'status'=>false,
            'message'=> $response,
            // 'message'=>'Virtual account created successfully'
        ];

        if($result->status == 200){

            // check if the user has a virtual accoun already. if true turn the status off
            $getVirtualAccount = VitualAccount::where('user_id',Auth::id())
            ->where('provider','fintava')
            ->where('provider_id','virtual_account')
            ->where('type', $type)
            ->where('status',1)
            ->where('deleted_at',0)
            ->orderBy('id','DESC')->first();

            if($getVirtualAccount){
                $getVirtualAccount->status = 0;
                $getVirtualAccount->save();
            }

            $account_name= $result->data->virtualAcctName;
            $account_number= $result->data->virtualAcctNo;
            $bank= $result->data->bank;
            $reference= $result->data->merchantReference;
            $timeLimit= $result->data->expireTimeInMin;
            $accountType= 'virtual_account';

            $createVirtualAccount = $bankAccountController->createVirtualAccount(Auth::id(), $wallet->id, $accountType, $bank, $timeLimit, $account_name, $account_number,  'fintava',$reference, 1);

            $createVirtualAccount->type = $type;
            $createVirtualAccount->save();

            return [
                'status'=>true,
                'data'=> $createVirtualAccount,
                'message'=>'Virtual account created successfully'
            ];

        } else{
            return [
                'status' => false,
                'message' =>$result->message,
            ];
        }
    }

    public function generateVirtualAccountCheck(){
        $url = $this->demoBaseURL ."virtual-wallet/generate";

        // devBaseUrl
        // liveBaseURL
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Authorization:". $this->demoToken,
            "accept: application/json",
            "content-Type: application/json",
        );

        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $data = json_encode(array(
            'customerName' => 'paykode - chimobi',
            'expireTimeInMin' => 30,
            'merchantReference' => 'work8ing',
            'description' => 'DYNAMIC_FUND', 
            'email' => 'working@email.com',
            'amount' => 100,
            'phone' => '07040733267',
        ));

        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($curl);
        curl_close($curl);

        $result=json_decode($response);
        return $response;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    // public function getAccountUsingType($id){
    //     $virtualAccount = VitualAccount::where('user_id',Auth::id())
    //     ->where('status',1)
    //     ->where('provider','fintava')
    //     ->where('type',$id)
    //     ->where('deleted_at',0)
    //     ->orderBy('id','DESC')->first();

    //     if(!$virtualAccount){
    //         return false;
    //     }

    //     return $virtualAccount;
    // }
    // /**
    //  * Display the specified resource.
    //  */
    // public function show(string $id){
    //     $url = $this->liveBaseURL . "customers/details?phone=".$id;

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     return $response;
    // }

    // public function transactionByReference(string $id){

    //     $liveToken = 'live_$2b$05$d/OQEbzu96J.QUA9RNOJeezYqr3wQvxjKzO5NO9pPeDQd22Rcgpsi';
    //     $liveUrl = 'https://live.fintavapay.com/api/dev/';

    //     $url = $liveUrl . "transaction/reference/".$id;
    //     // $url = $this->liveBaseURL . "transaction/reference/".$id;

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $liveToken,
    //         // "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     $result=json_decode($response);

    //     // failed status = 404
    //     // success status = 200
    //     return $result;
    //     // return $result->data->status;
    // }

    // public function getVirtualAccountWithWalletId(string $id){
    //     $url = $this->liveBaseURL . "customers/".$id;

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     return $response;
    // }

    // public function banklist(){
    //     $url = $this->liveBaseURL . "banks";

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     $result=json_decode($response, true);

    //     // return $result;
    //     if(!$result){
            
    //         return response()->json([
    //             'status' => false,
    //             'data' => [],
    //             'message' => 'No Data Found',
    //         ], 401);

    //     } else{
            
    //         $bankDetails = collect($result['data'])->map(function ($bank) {
    //             return [
    //                 'name' => $bank['name'],
    //                 'code' => $bank['code']
    //             ];
    //         });
            
    //         return response()->json([
    //             'status' => true,
    //             // 'data' => [
    //             //     'banks' => $bankDetails,
    //             // ],
    //             'banks' =>$bankDetails,
    //             'message' => 'Bank List',
    //         ], 201);
    //     }
    // }

    // public function verifyAccount(Request $request){

    //     $validation = Validator::make($request->all(), [ 
    //         'bank'=>'required', 
    //         'account_number' => 'required', // Account Number 
    //     ]);

    //     if ($validation->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'data' =>$validation->errors(),
    //             'message' => 'Error, empty field detected',
    //         ], 401);
    //     }

    //     $url = $this->liveBaseURL . "name/enquiry?accountNumber=". $request->account_number ."&sortCode=".$request->bank;

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     $res=json_decode($response);
    //     // return $res->status;

    //     if($res->status == 400){

    //         return response()->json([
    //             'status'=>false,
    //             'data'=>[],
    //             'message'=>'Account verification failed',
    //         ],401);

    //     }else{

    //         if($res->data->status == true){

    //             $result = $res->data->account;
                
    //             return response()->json([
    //                 'status'=>true,
    //                 'data'=>[
    //                     'account_number'=>$result->accountNumber,
    //                     'account_name'=>$result->accountName,
    //                     'bank_code'=>$result->bankCode,
    //                 ],
    //                 'message'=>'Account Verified',
    //             ],201);

    //         } else{
    //             return response()->json([
    //                 'status'=>false,
    //                 'data'=>[],
    //                 'message'=>'Account verification failed',
    //             ],401);
    //         }
            
    //     }
    // }

    // public function transferMain(Request $request){

    //     $walletController=new WalletController();
    //     // $bankAccountController=new BankAccountController();
    //     // $PaystackController= new PaystackController();
    //     $transactionController= new TransactionController();
    //     $firewall=new FirewallController();
    //     $TransferController= new TransferController(); 
    
    //     $validation=Validator::make($request->all(),[
    //         'wallet'=>'required',
    //         'bank_code'=>'required',
    //         'bank_name'=>'required',
    //         'account_number'=>'required',
    //         'account_name'=>'required',
    //         'amount'=>'required',
    //         'reference'=>'required',
    //         'transaction_id'=>'required',
    //         'currency'=>'required',
    //         'description'=>'sometimes',
    //         'code'=>'required',
    //         ]
    //     );

    //     if($validation->fails()){
    //         return response()->json([
    //         'status'=>false,
    //         'data'=>$validation->errors(),
    //         'message'=>'Some fields are empty', 
    //         ],401);
    //     }

    //     //check if the amount is less than 1000, if true return error
    //     if($request->amount < 100){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Amount must be greater than NGN 100'
    //         ],401);
    //     }

    //     $wallet= $walletController->GetUserWallet(Auth::id(),$request->wallet);
    //     if(!$wallet){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Sorry wallet does not exist'
    //         ],401);
    //     }
        
    //     //check Transfer PIN
    //     $walletPIN= $walletController->CheckPIN($request->wallet,$request->code);
    //     if(!$walletPIN['status']){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => $walletPIN['message'],
    //         ], 401);
    //     }

    //     //check wallet is allowed to carry out this transaction
    //     $wallet_status= $walletController->GetWalletStatu(Auth::id(),$request->wallet,$check='debit',$desired=null);
    //     if(!$wallet_status){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'You have been blocked from carrying out this transaction, please contact customer support'
    //         ],401);
    //     }

    //     //check pending transfer transaction exist 
    //     $transaction=$transactionController->SingleTransactionWithType($request->transaction_id,Auth::id(),'transfer');
    //     if(!$transaction){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Fatal Error invalid transaction, please try again.',
    //         ], 401);
    //     }

    //     // check if the transaction id has already been used
    //     $CheckUsedtransaction= Transfer::where('transaction_id',$request->transaction_id)->orderBy('id','DESC')->first();
    //     if($CheckUsedtransaction){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Error, transaction already used. Contact Paykode for help',
    //         ], 401);
    //     }


    //     //verify funds
    //     $firwall_verify= $firewall->verifyFunds(Auth::id(),$wallet->wallet_balance);
    //     if(!$firwall_verify){
    //         return response()->json([
    //                 'status'=>false,
    //                 'data'=> [],
    //                 'message'=>' Error 419, inconsistent activity detected. '
    //             ],402);
    //     }

    //     $check_limit= $firewall->check_limit(Auth::id(),$wallet->id,$request->amount);
    //     if(!$check_limit['status']){
    //         return response()->json([
    //                 'status'=>false,
    //                 'data'=> [],
    //                 'message'=>$check_limit['message']
    //             ],402);
    //     }

    //     $bankAccountController = new BankAccountController;

    //     // check if the user is using a temporary account
    //     $vitualAccount = $bankAccountController->verifyVirtualAccount(Auth::id());

    //     // check if the user has a vitual account
    //     if(!$vitualAccount){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'User has not yet generated an account'
    //         ],401);
    //     }

    //     //Check where the account is linked to the Account Group (Type)
    //     $userVerify = UserVerified::where('user_id',Auth::id())->where('status',1)->where('default',1)->orderBy('id','DESC')->first();

    //     //get Account Group
    //     $getAccountGroup = AccountType::where('id',$userVerify->account_id)->first();
    //     $transferLimit = $getAccountGroup->transfer_limit;
    //     $transactionLimit = $getAccountGroup->transaction_limit;
        
    //     // check if the user has passed his transaction limit
    //     if($transferLimit){

    //         if($request->amount > $transferLimit){
    //             return response()->json([
    //                 'status'=>false,
    //                 'data'=> [],
    //                 'message'=>'You have elapse your daily transfer limit'
    //             ],401);
    //         }
    //     }

    //     // get the total transaction for the day
    //     $totalDailyTransaction = $transactionController->totalDailyTransactionAmount(Auth::id());

    //     // check if there is $totalDailyTransaction
    //     if($totalDailyTransaction){

    //         if($transactionLimit){
    //             if($totalDailyTransaction > $transactionLimit){
    //                 return response()->json([
    //                     'status'=>false,
    //                     'data'=> [],
    //                     'message'=>'You have elapse your daily transaction limit'
    //                 ],401);
    //             }
    //         }
            
    //     }

    //     //Check transaction Limit
    //     $ResourceController=new ResourceController;

    //     //get our charge from the data base
    //     $charge = Pricing::where('type','transfer_charge')->first();

    //     if($charge){
    //         $paycode_charge = (float) $charge->price;
    //     }else{
    //         $paycode_charge = 0;
    //     }

    //     $wallet_balance= $wallet->wallet_balance;
    //     $transfer_amount= $ResourceController->cleanNumber($request->amount);

    //     if ($request->amount > 0) {
    //         if ($request->amount <= 5000) {
    //             $vat = 10;
    //         } elseif ($request->amount > 5000 && $request->amount <= 50000) {
    //             $vat = 26;
    //         } elseif ($request->amount > 50000) {
    //             $vat = 50;
    //         }
    //     } else {
    //         $vat = 0;
    //     }

    //     // $vat = (float) $TransferController->vat($transfer_amount);
    //     // $transfer_amount2= $request->amount;
    //     $transaction_changes = $vat + $paycode_charge;
    //     // $transaction_changes = $vat;
    //     // $transaction_changes=0;

    //     $tranfer_amount_plus_charges=$request->amount+$transaction_changes;
    //     if($tranfer_amount_plus_charges>$wallet_balance){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Sorry insufficient balance '.$tranfer_amount_plus_charges
    //         ],401);
    //     }
        
    //     // $url = $this->liveBaseURL ."bank/credit";
    //     // // return $url;

    //     // $curl = curl_init($url);
    //     // curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     // $headers = array(
    //     //     "Authorization:". $this->liveToken,
    //     //     "accept: application/json",
    //     //     "content-Type: application/json",
    //     // );

    //     // curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     // $data = json_encode(array(
    //     //     'narration' => $request->narration,
    //     //     'accountNumber' => $request->account_number,
    //     //     'accountName' => $request->account_name,
    //     //     'amount' => $request->amount,
    //     //     'sortCode' => $request->sort_code,
    //     //     'sourceId' => $request->source_id,
    //     // ));

    //     // curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

    //     // $response = curl_exec($curl);
    //     // curl_close($curl);

    //     // $result=json_decode($response);
    //     // return $response;

    //     $transfer= $TransferController->NewTransfer(Auth::id(), $channel_id=null, $request->currency,$request->wallet, $request->transaction_id, $request->amount,$gateway_amount=null,$gateway_id = null,$gateway_integration_id = null,$gateway_transfer_code = null,$gateway_recepient_code=null,$gateway_transfer_type=null,$gateway_transfer_name = null,$authorization_code = null,$request->account_number,$request->account_name,$request->bank_code,$request->bank_name,$request->description,$gateway_channel=null,$description=null,$transacton_source='bank_transfer_fintava',$status=0,$transaction_changes);

    //     //debit user
    //     $wallet->wallet_balance=$wallet_balance-$tranfer_amount_plus_charges;
    //     $wallet->save();

    //     //add details to wallet history
    //     $walletHistory = new WalletBalanceHistoryController();

    //     $walletHistory->insert(Auth::id(),$request->transaction_id,$request->wallet,$wallet_balance,$wallet->wallet_balance,$tranfer_amount_plus_charges,'debit','transfer',$status=1);
        
    //     //this is this transaction is processing
    //     $transaction->transaction_status=5; //means processing 
    //     $transaction->transaction_date=date('Y-m-d');
    //     $transaction->transaction_time= time();
    //     $transaction->save();

    //     //check if benefitiary exist
    //     $benefitiary=$TransferController->CheckAccountNumberExist(Auth::id(),$request->account_number,$request->bank_code);
    //     if(!$benefitiary){
    //         //Save Benefitiary
    //         $TransferController->Insert($channel_id=null,Auth::id(),$request->account_number,$request->account_name,$request->bank_name,$request->bank_code,$account_status=1);
    //     } else{

    //         $benefitiary->bank_name = $request->bank_name;
    //         $benefitiary->bank_code = $request->bank_code;
    //         $benefitiary->save();
            
    //     }


    //     $vtu = Transfer::findOrFail($transfer->id);

    //     TransferEvent::dispatch($vtu);

    //     return response()->json([
    //         'status' => true,
    //         'data' => new TransferResource($transfer), 
    //         // 'more' => $vtu,
    //         'message' => 'Transfer has been sent',
    //     ], 201);
    // }

    // public function transfer(Request $request){

    //     $walletController=new WalletController();
    //     // $bankAccountController=new BankAccountController();
    //     // $PaystackController= new PaystackController();
    //     $transactionController= new TransactionController();
    //     $firewall=new FirewallController();
    //     $TransferController= new TransferController(); 
    
    //     $validation=Validator::make($request->all(),[
    //         'wallet'=>'required',
    //         'bank_code'=>'required',
    //         'bank_name'=>'required',
    //         'account_number'=>'required',
    //         'account_name'=>'required',
    //         'amount'=>'required',
    //         'reference'=>'required',
    //         'transaction_id'=>'required',
    //         'currency'=>'required',
    //         'description'=>'sometimes',
    //         'code'=>'required',
    //         ]
    //     );

    //     if($validation->fails()){
    //         return response()->json([
    //         'status'=>false,
    //         'data'=>$validation->errors(),
    //         'message'=>'Some fields are empty', 
    //         ],401);
    //     }

    //     //check if the amount is less than 1000, if true return error
    //     if($request->amount < 100){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Amount must be greater than NGN 100'
    //         ],401);
    //     }

    //     $wallet= $walletController->GetUserWallet(Auth::id(),$request->wallet);
    //     if(!$wallet){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Sorry wallet does not exist'
    //         ],401);
    //     }
        
    //     //check Transfer PIN
    //     $walletPIN= $walletController->CheckPIN($request->wallet,$request->code);
    //     if(!$walletPIN['status']){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => $walletPIN['message'],
    //         ], 401);
    //     }

    //     //check wallet is allowed to carry out this transaction
    //     $wallet_status= $walletController->GetWalletStatu(Auth::id(),$request->wallet,$check='debit',$desired=null);
    //     if(!$wallet_status){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'You have been blocked from carrying out this transaction, please contact customer support'
    //         ],401);
    //     }

    //     //check pending transfer transaction exist 
    //     $transaction=$transactionController->SingleTransactionWithType($request->transaction_id,Auth::id(),'transfer');
    //     if(!$transaction){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Fatal Error invalid transaction, please try again.',
    //         ], 401);
    //     }

    //     // check if the transaction id has already been used
    //     $CheckUsedtransaction= Transfer::where('transaction_id',$request->transaction_id)->orderBy('id','DESC')->first();
    //     if($CheckUsedtransaction){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Error, transaction already used. Contact Paykode for help',
    //         ], 401);
    //     }


    //     //verify funds
    //     // $firwall_verify= $firewall->verifyFunds(Auth::id(),$wallet->wallet_balance);
    //     // if(!$firwall_verify){
    //     //     return response()->json([
    //     //             'status'=>false,
    //     //             'data'=> [],
    //     //             'message'=>' Error 419, inconsistent activity detected. '
    //     //         ],402);
    //     // }

    //     // $check_limit= $firewall->check_limit(Auth::id(),$wallet->id,$request->amount);
    //     // if(!$check_limit['status']){
    //     //     return response()->json([
    //     //             'status'=>false,
    //     //             'data'=> [],
    //     //             'message'=>$check_limit['message']
    //     //         ],402);
    //     // }

    //     $bankAccountController = new BankAccountController;

    //     // check if the user is using a temporary account
    //     $vitualAccount = $bankAccountController->verifyVirtualAccount(Auth::id());

    //     // check if the user has a vitual account
    //     if(!$vitualAccount){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'User has not yet generated an account'
    //         ],401);
    //     }

    //     //Check where the account is linked to the Account Group (Type)
    //     $userVerify = UserVerified::where('user_id',Auth::id())->where('status',1)->where('default',1)->orderBy('id','DESC')->first();

    //     //get Account Group
    //     $getAccountGroup = AccountType::where('id',$userVerify->account_id)->first();
    //     $transferLimit = $getAccountGroup->transfer_limit;
    //     $transactionLimit = $getAccountGroup->transaction_limit;
        
    //     // check if the user has passed his transaction limit
    //     if($transferLimit){

    //         if($request->amount > $transferLimit){
    //             return response()->json([
    //                 'status'=>false,
    //                 'data'=> [],
    //                 'message'=>'You have elapse your daily transfer limit'
    //             ],401);
    //         }
    //     }

    //     // get the total transaction for the day
    //     $totalDailyTransaction = $transactionController->totalDailyTransactionAmount(Auth::id());

    //     // check if there is $totalDailyTransaction
    //     if($totalDailyTransaction){

    //         if($transactionLimit){
    //             if($totalDailyTransaction > $transactionLimit){
    //                 return response()->json([
    //                     'status'=>false,
    //                     'data'=> [],
    //                     'message'=>'You have elapse your daily transaction limit'
    //                 ],401);
    //             }
    //         }
            
    //     }

    //     //Check transaction Limit
    //     $ResourceController=new ResourceController;

    //     //get our charge from the data base
    //     $charge = Pricing::where('type','transfer_charge')->first();

    //     if($charge){
    //         $paycode_charge = (float) $charge->price;
    //     }else{
    //         $paycode_charge = 0;
    //     }

    //     $wallet_balance= $wallet->wallet_balance;
    //     $transfer_amount= $ResourceController->cleanNumber($request->amount);

    //     // get the vat
    //     if ($request->amount > 0) {
    //         if ($request->amount <= 5000) {
    //             $vat = 10;
    //         } elseif ($request->amount > 5000 && $request->amount <= 50000) {
    //             $vat = 26;
    //         } elseif ($request->amount > 50000) {
    //             $vat = 50;
    //         }
    //     } else {
    //         $vat = 0;
    //     }

    //     // $vat = (float) $TransferController->vat($transfer_amount);
    //     // $transfer_amount2= $request->amount;
    //     $transaction_changes = $vat + $paycode_charge;
    //     // $transaction_changes = $vat;
    //     // $transaction_changes=0;

    //     $tranfer_amount_plus_charges=$request->amount+$transaction_changes;
    //     if($tranfer_amount_plus_charges>$wallet_balance){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Sorry insufficient balance '.$tranfer_amount_plus_charges
    //         ],401);
    //     }
        
    //     // $url = $this->liveBaseURL ."bank/credit";
    //     // // return $url;

    //     // $curl = curl_init($url);
    //     // curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     // $headers = array(
    //     //     "Authorization:". $this->liveToken,
    //     //     "accept: application/json",
    //     //     "content-Type: application/json",
    //     // );

    //     // curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     // $data = json_encode(array(
    //     //     'narration' => $request->narration,
    //     //     'accountNumber' => $request->account_number,
    //     //     'accountName' => $request->account_name,
    //     //     'amount' => $request->amount,
    //     //     'sortCode' => $request->sort_code,
    //     //     'sourceId' => $request->source_id,
    //     // ));

    //     // curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

    //     // $response = curl_exec($curl);
    //     // curl_close($curl);

    //     // $result=json_decode($response);
    //     // return $response;

    //     $transfer= $TransferController->NewTransfer(Auth::id(), $channel_id=null, $request->currency,$request->wallet, $request->transaction_id, $request->amount,$gateway_amount=null,$gateway_id = null,$gateway_integration_id = null,$gateway_transfer_code = null,$gateway_recepient_code=null,$gateway_transfer_type=null,$gateway_transfer_name = null,$authorization_code = null,$request->account_number,$request->account_name,$request->bank_code,$request->bank_name,$request->description,$gateway_channel=null,$description=null,$transacton_source='bank_transfer_fintava',$status=0,$transaction_changes);

    //     //debit user
    //     $wallet->wallet_balance=$wallet_balance-$tranfer_amount_plus_charges;
    //     $wallet->save();

    //     //add details to wallet history
    //     $walletHistory = new WalletBalanceHistoryController();

    //     $walletHistory->insert(Auth::id(),$request->transaction_id,$request->wallet,$wallet_balance,$wallet->wallet_balance,$tranfer_amount_plus_charges,'debit','transfer',$status=1);
        
    //     //this is this transaction is processing
    //     $transaction->transaction_status=5; //means processing 
    //     $transaction->transaction_date=date('Y-m-d');
    //     $transaction->transaction_time= time();
    //     $transaction->save();

    //     //check if benefitiary exist
    //     $benefitiary=$TransferController->CheckAccountNumberExist(Auth::id(),$request->account_number,$request->bank_code);
    //     if(!$benefitiary){
    //         //Save Benefitiary
    //         $TransferController->Insert($channel_id=null,Auth::id(),$request->account_number,$request->account_name,$request->bank_name,$request->bank_code,$account_status=1);
    //     } else{

    //         $benefitiary->bank_name = $request->bank_name;
    //         $benefitiary->bank_code = $request->bank_code;
    //         $benefitiary->save();
            
    //     }


    //     //Generate an OTP
    //     $OTP= random_int(111111, 999999);

    //     $OtpController=new OtpController();

    //     $OtpController->Insert($OTP,$transfer->id,Auth::id(),'verify_transfer');

    //     // get user
    //     $user = User::find(Auth::id());
        
    //     // $resourceController= new ResourceController();
    //     $sendSMS= new TemiiSMSController();
    //     $data = array(
    //         "api_key" => "TLCk8RPdNy9agQnG7562Ahue3KjsIhesMKhgLMDVPgSh4aTMJSScsgTZOpgVSt",
    //         "to" => '+234'.substr($user->phone_number, 1),
    //         "from" => "Paykode",
    //         "sms" => " Your OTP is ". $OTP,
    //         "type" => "plain",
    //         "channel" => "dnd" );
    //     $sendSMS->sms($data);

    //     return response()->json([
    //         'status' => true,
    //         'data' => new TransferResource($transfer), 
    //         // 'more' => $vtu,
    //         'message' => 'Please confirm the transfer by inputing the OTP sent to '.$user->phone_number,
    //     ], 201);
    // }

    // public function verifyTransfer(Request $request){

    //     $OtpController=new OtpController();
    //     $ResourceController = new ResourceController();

    //     //required field
    //     $validation = Validator::make($request->all(), [ 
    //         'transfer_id' => 'int|required',
    //         'otp' => 'int|required',
    //         'otp_type' => 'required',
    //     ]);

    //     if ($validation->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'data' =>$validation->errors(),
    //             'message' => 'Error, there are empty field detected',
    //         ], 401);
    //     }

    //     if($request->otp_type != 'verify_transfer'){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Invalid OTP type',
    //         ], 401);
    //     }

        
    //     //get the OTP details using the OTP supplied parameter
    //     $otpDetails=$OtpController->GetOpt($request->otp, $request->otp_type);
    //     if(!$otpDetails){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Unexpected error, invalid details please try again.',
    //         ], 401);
    //     }
    //     // minutes diff from otp confirmation
    //     $minutes= $ResourceController->time_diff(time(), $otpDetails->time,'minutes'); 

    //     //allow is less than 5 minutes
    //     //Make sure the user did not waste more than five minutes from the time the OTP was confirmed before proceeding to receive the funds
    //     if($minutes>5){
    //         return response()->json([
    //             'status' => false,
    //             'data' =>[],
    //             'message' => 'Transaction time out.',
    //         ], 401);
    //     }

    //     $vtu = Transfer::findOrFail($request->transfer_id);

    //     TransferEvent::dispatch($vtu);

    //     return response()->json([
    //         'status' => true,
    //         'data' => new TransferResource($vtu), 
    //         // 'more' => $vtu,
    //         'message' => 'Transfer has been sent',
    //     ], 201);

    // }

    // public function resendTransferOtp($id){

    //     $transfer = Transfer::where('user_id',Auth::id())
    //     ->where('id', $id)
    //     ->where('status',0)
    //     ->orderBy('id','DESC')->first();

    //     if(!$transfer){
    //         return response()->json([
    //             'status'=>false,
    //             'data'=> [],
    //             'message'=>'Transfer not found '
    //         ],401);
    //     }

    //     //Generate an OTP
    //     $OTP= random_int(111111, 999999);

    //     $OtpController=new OtpController();

    //     $OtpController->Insert($OTP,$transfer->id,Auth::id(),'verify_transfer');

    //     // get user
    //     $user = User::find(Auth::id());
        
    //     // $resourceController= new ResourceController();
    //     $sendSMS= new TemiiSMSController();
    //     $data = array(
    //         "api_key" => "TLCk8RPdNy9agQnG7562Ahue3KjsIhesMKhgLMDVPgSh4aTMJSScsgTZOpgVSt",
    //         "to" => '+234'.substr($user->phone_number, 1),
    //         "from" => "Paykode",
    //         "sms" => " Your OTP is ". $OTP,
    //         "type" => "plain",
    //         "channel" => "dnd" );
    //     $sendSMS->sms($data);

    //     return response()->json([
    //         'status' => true,
    //         'data' => new TransferResource($transfer), 
    //         // 'more' => $vtu,
    //         'message' => 'The OTP have been resent successfully',
    //     ], 201);
    // }

    // public function getBankUsingBankCode($bank_code=null){
    //     $url = $this->liveBaseURL . "banks";

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);
        
    //     $result=json_decode($response, true);

    //     // Check if the 'data' key exists in the result and it is an array
    //     if (isset($result['data']) && is_array($result['data'])) {

    //         // get the bank code
    //         $bankCode = $bank_code;
            
    //         // Loop through the 'data' array
    //         foreach ($result['data'] as $bank) {
    //             // Check if the 'name' key exists in each bank entry
    //             if (isset($bank['name'])) {
                    
    //                 if($bank['code'] == $bankCode){
    //                     return $bank['name'];
    //                 }
    //             }
    //         }
            
    //         return null;
    //     } else {

    //         return null;
    //     }
    // }

    // public function verifyBVN($bvn=null){
    //     $url = $this->liveBaseURL . "compliance/verify/bvn?bvn=". $bvn;

    //     $curl = curl_init($url);
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     // curl_setopt($curl, CURLOPT_POST, true);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    //     $headers = array(
    //         "Authorization:". $this->liveToken,
    //         "accept: application/json",
    //         "content-Type: application/json",
    //     );

    //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    //     $response = curl_exec($curl);
    //     curl_close($curl);

    //     $result=json_decode($response);
        
    //     return $result;
    // }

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

}


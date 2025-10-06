<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Database\DatabaseController;
use App\Http\Controllers\Upload\UploadController;
use App\Http\Controllers\Wallet\WalletController;
use App\Http\Resources\ProductResources;
use App\Models\Business\Business;
use App\Models\Business\BusinessDetail;
use App\Models\Business\BusinessSubscription;
use App\Models\Settings\City;
use App\Models\Settings\Country;
use App\Models\Settings\Industry;
use App\Models\Settings\State;
use App\Models\Software\Software;
use App\Models\Software\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $industries = Industry::where('status', 1)->where('deleted_at', 0)->get();
        $subscriptions = Subscription::where('status', 1)->where('deleted_at', 0)->get();

        $country = Country::get();

        // pluck the country id 
        $countryId = $country->pluck('id');

        // $state = State::whereIn('country_id',$countryId)->get();
        // $city = City::whereIn('country_id',$countryId)->get();

        return view('user.business-create', compact('user', 'industries', 'subscriptions', 'country'));
    }

    public function businessList(){
        $user = Auth::user();
        $business = Business::where('user_id', Auth::id())->where('status', 1)->where('deleted_at', 0)->get();

        return view('user.business-list', compact('user', 'business'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)->pluck('name', 'id');
        return response()->json($states);
    }

    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->pluck('name', 'id');
        return response()->json($cities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $uploadController = new UploadController();
        $databaseController = new DatabaseController();
        $walletController = new WalletController();

        $validation = Validator::make($request->all(), [
            'name' => 'required|string',
            'description' => 'required|string',
            'email' => 'required|string|email',
            'phone_number' => 'required|string',
            'address' => 'required|string',
            'url' => 'required|string',
            'industry' => 'required|string',
            'country' => 'required|string',
            'state' => 'required|string',
            // 'city' => 'required|string',
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'password' => [
                'required',
                Password::min(8)
                    ->max(16)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ],
            'confirm_password' => 'required|string',
            
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }

        // password verification 
        if($request->password !== $request->confirm_password){
            return redirect()->back()->with('error', 'Mismatched password and confirm password');
        }

        // get user wallet id
        $wallet = $walletController->show(Auth::id());
        if(!$wallet){
            return redirect()->back()->with('error', 'User wallet not found');
        }

        // remove space form the url
        $URL = str_replace(' ', '', $request->url);

        // change to to lowercase
        $URL = strtolower($URL);

        // check if business name exist
        $businessName = $this->getBusinessName($request->name);

        if($businessName){
            return redirect()->back()->with('error', 'Business name already exist');
        }

        // check if business email exist
        $businessEmail = $this->getBusinessEmail($request->email);

        if($businessEmail){
            return redirect()->back()->with('error', 'Business email already exist');
            
        }

        // check if business Url exist
        $businessUrl = $this->getBusinessUrl($URL);

        if($businessUrl){
            return redirect()->back()->with('error', 'Business URL already exist');
        }

        $password = Hash::make($request->password);

        $business = $this->insertBusiness(
            $request->channel_id,
            Auth::id(),
            $wallet->id,
            null,
            $request->industry,
            $URL,
            $request->name,
            $request->description,
            $request->phone_number,
            $request->email,
            $request->address,
            1 // Assuming status is active
        );

        if(!$business){
            return redirect()->back()->with('error', 'Failed to create business');
        }

        if($request->file('logo')){

            $file = $request->file('logo');
            $file->store('public/app_images'); 
            $file_name = $file->hashName().time();
            $file_path='app_images/'.$file_name;
            $upload_type='business_icon';

            $upload=$uploadController->NewUpload($channel_id=null,Auth::id(),$business->id,$business->id,$file_name,$file_path,$url=null,$upload_type,$upload_sort=1,$status=1);

            // $upload->upload_status =1;
            // $upload->save();

            $business->profile_upload_id = $upload->id;
            $business->save();
        }

        // store business detail
        $businessDetail = $this->insertBusinessDetail(
            $business->id,
            $request->channel_id,
            Auth::id(),
            $wallet->id,
            $request->country,
            $request->state,
            $request->city,
           null,
            1 // Assuming status is active
        );

        if(!$businessDetail){
            return redirect()->back()->with('error', 'Failed to create business detail');
        }

        $newDbName = $URL;
        
        $user = User::find(Auth::id());

        $createDatabase = $databaseController->create($newDbName, $user, $business, $password, $businessDetail);

        if($createDatabase['status'] == false){
            return redirect()->back()->with('error', $createDatabase['message']);
            
        }

        return redirect()->back()->with('success', 'Business created successfully!');

    }

    public function softwares()
    {
        $software = Software::where('status', 1)->where('deleted_at', 0)->get();

        return response()->json([
            'status' => true,
            'data' => $software
        ]);
    }

    public function subscriptionPlan($id)
    {
        $subscription = Subscription::where('software_id', $id)->where('status', 1)->where('deleted_at', 0)->get();

        return response()->json([
            'status' => true,
            'data' => ProductResources::collection($subscription)
        ]);
    }

    public function getBusinessName($name){
        $result = Business::where('name', $name)->first();
        
        if(!$result){
            return false;
        }

        return $result;
    }

    public function getBusinessEmail($email){
        $result = Business::where('email', $email)->first();
        
        if(!$result){
            return false;
        }

        return $result;
    }

    public function getBusinessUrl($url){
        $result = Business::where('username', $url)->first();
        
        if(!$result){
            return false;
        }

        return $result;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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

    public function insertBusiness($channel_id, $user_id, $wallet_id, $icon, $industry_id, $url, $name, $description, $phone_number, $email, $address, $status){
        $result = Business::create([
            'channel_id'        => $channel_id,
            'user_id'           => $user_id,
            'wallet_id'         => $wallet_id,
            'profile_upload_id' => $icon,
            'industry_id'       => $industry_id,
            'username'          => $url,
            'name'              => $name,
            'description'       => $description,
            'phone_number'      => $phone_number,
            'email'             => $email,
            'address'           => $address,
            'date'              => date('Y-m-d'),
            'time'              => time(),
            'status'            => $status,
        ]);

        if(!$result){
            return false;
        }

        return $result;

    }

    public function insertBusinessDetail($business_id, $channel_id, $user_id, $wallet_id, $country_id, $state_id, $city_id, $website, $status){
        
        $result = BusinessDetail::create([
            'business_id' => $business_id,
            'channel_id'  => $channel_id,
            'user_id'     => $user_id,
            'wallet_id'   => $wallet_id,
            'country_id'  => $country_id,
            'state_id'    => $state_id,
            'city_id'     => $city_id,
            'website'     => $website,
            'date'        => date('Y-m-d'),
            'time'        => time(),
            'status'      => $status,
        ]);

        return $result ?: false;
    }

    public function insertBusinessSubscription($user_id, $wallet_id, $business_id, $subscription_id, $start_date, $end_date, $duration, $status){
        
        $result = BusinessSubscription::create([
            'user_id'         => $user_id,
            'wallet_id'       => $wallet_id,
            'business_id'     => $business_id,
            'subscription_id' => $subscription_id,
            'start_date'      => $start_date,
            'end_date'        => $end_date,
            'duration'        => $duration,
            'status'          => $status,
            'time'      => time(),
            'date'      => date('Y-m-d'),
        ]);

        return $result ?: false;
    }

    public function createSubDomain(){

        $cpanelUrl = 'https://162.0.214.137:2003';

        $username = "paykvbcw";
        $apiKey   = "X1uYFMunUM1hLabes1WimtWFiczBwFXK";
        $subdomain = "chimobi.paykode.com";
        $dir = "/home/paykvbcw/public_html/chimobi";

        $url = $cpanelUrl . "/index.php?api=json&act=addsubdomain";

        $postData = [
            "domain" => $subdomain,
            "alldir" => $dir,
            "addsubdomain" => 1
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$apiKey");
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);


        $response = curl_exec($ch);

        if ($response === false) {
            return "Error: " . curl_error($ch);
        }

        $result=json_decode($response, true);


        curl_close($ch);
        
        return $result; // JSON response
    }


}

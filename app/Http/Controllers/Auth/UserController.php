<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Upload\UploadController;
use App\Models\Auth\UserDetail;
use App\Models\Settings\Country;
use App\Models\Software\Software;
use App\Models\Software\Subscription;
use App\Models\Software\SubscriptionFeature;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        return view('user.dashboard', compact('user'));

    }

    public function profile()
    {
        $user = Auth::user();
        $country = Country::get();

        return view('user.edit-profile', compact('user', 'country'));

    }

    public function download(){
        $user = Auth::user();

        return view('user.download', compact('user'));
    }

    public function password(){
        $user = Auth::user();

        return view('user.update-password', compact('user'));
    }

    public function checkApiStatus()
    {
        return response()->json([
            'status' => 'API is working fine'
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(Request $request, string $id)
    {
        // get the user
        $user = User::find($id);
        if(!$user){
            return redirect()->back()->with('error', 'Unauthenticated user!');
        }

        $validation = Validator::make($request->all(), [
            'old_password' => 'required|string',
            'password' => [
                'required',
                Password::min(8),
                    // ->max(16)
                    // ->mixedCase()
                    // ->letters()
                    // ->numbers()
                    // ->symbols(),
            ],
            'confirm_password' => 'required|string',
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }

        // check if the password is same as the user password
        if(Hash::check($request->old_password,$user->password)){
            return redirect()->back()->with('error', 'Mismatched old password and current password');
        }

        // password verification 
        if($request->password !== $request->confirm_password){
            return redirect()->back()->with('error', 'Mismatched password and confirm password');
        }

        // update the password
        $user->password = Hash::make($request->password);
        $userChanged = true;

        return redirect()->back()->with('success', 'User password updated successfully!');

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        dd([
        'auth_user' => Auth::user(),
        'session_id' => $request->session()->getId(),
        'all_session' => $request->session()->all(),
    ]);

        // Check if the authenticated user exists. This is safer.
        $user = Auth::user();
        
        // but acts as a good safeguard.
        if (!$user) {
            // You should not usually hit this if your route is correctly using 'auth' middleware
            return redirect()->route('login')->with('error', 'Your session has expired.');
        }

        $uploadController = new UploadController();

        // $validation = Validator::make($request->all(), [
        //     'first_name' => 'sometimes|nullable|string',
        //     'last_name' => 'sometimes|nullable|string',
        //     'phone_number' => 'sometimes|nullable|string',
        //     'country' => 'sometimes|nullable|string',
        //     'state' => 'sometimes|nullable|string',
        //     'city' => 'sometimes|nullable|string',
        //     'dob' => 'sometimes|nullable|date',
        //     'icon' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:2048',
        // ]);

        // if ($validation->fails()) {
        //     return redirect()->back()->withErrors($validation)->withInput();
        // }

        if ($request->first_name) {
            $user->first_name = $request->first_name;
            $userChanged = true;
        }

        if ($request->last_name) {
            $user->last_name = $request->last_name;
            $userChanged = true;
        }

        if ($request->phone_number) {
            $user->phone_number = $request->phone_number;
            $userChanged = true;
        }

        if($request->file('icon')){

            $file = $request->file('icon');
            $file->store('public/app_images'); 
            $file_name = $file->hashName().time();
            $file_path='app_images/'.$file_name;
            $upload_type='user_icon';

            $upload = $uploadController->NewUpload($channel_id=null,Auth::id(),$user->id,$user->id,$file_name,$file_path,$url=null,$upload_type,$upload_sort=1,$status=1);

            // $upload->upload_status =1;
            // $upload->save();

            $user->icon = $upload->id;
            $userChanged = true;
        }

        if ($request->dob) {
            $userDetails = UserDetail::where('user_id', $user->id)->where('status', 1)->where('deleted_at', 0)->orderByDesc('id')->first();

            $userDetails->date_of_birth = $request->dob;
            $detailChanged = true;
        }

        if($request->country){
            // get the user details
            $userDetails = UserDetail::where('user_id', $user->id)->where('status', 1)->where('deleted_at', 0)->orderByDesc('id')->first();

            // check if has created user details
            if(!$userDetails){
                // create user details
                $userDetails = $this->insertUserDetail($user->id, null, null, null, null, 1);

                if(!$userDetails){
                    return redirect()->back()->with('error', 'Failed to create user details!');
                }
            }

            $userDetails->country_id = $request->country;
            $detailChanged = true;

        }

        if($request->state){
            $userDetails->state_id = $request->state;
            $detailChanged = true;
        }

        if($request->city){
            $userDetails->city_id = $request->city;
            $detailChanged = true;
        }

        if ($userChanged) {
            $user->save();
        }
        if ($detailChanged) {
            $userDetails->save();
        }

        return redirect()->back()->with('success', 'User profile updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function insertUserDetail($user_id, $country, $state, $city, $date_of_birth, $status){
        $result = UserDetail::create([
            'user_id' => $user_id,
            'country_id' => $country,
            'state_id' => $state,
            'city_id' => $city,
            'date_of_birth' => $date_of_birth,
            'date' => date('Y-m-d'),
            'time' => time(),
            'status' => $status,
        ]);

        if(!$result){
            return false;
        }

        return $result;
    }
}

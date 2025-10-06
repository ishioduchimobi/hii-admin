<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ResourceController;
use App\Models\Wallet\VitualAccount;
use App\Models\Wallet\Wallet;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    
    /**
     * Create new vitual bank account
     */
    public function createVirtualAccount($user_id=null, $wallet_id=null, $provider_id=null, $bank_name=null, $bank_code=null, $account_name=null, $account_number=null, $provider=null, $gateway_msg=null, $status=null){

        $response= VitualAccount::create([
            'user_id' =>$user_id, 
            'wallet_id' =>$wallet_id, 
            'provider_id' =>$provider_id, 
            'bank_name' => $bank_name,
            'bank_code' => $bank_code,
            'account_name' => $account_name,
            'account_number' => $account_number,
            'provider' => $provider,
            'gateway_msg' => $gateway_msg,
            'date' => date('Y-m-d'),
            'time' => time(),
            'status' => $status,
        ]);

        return $response;
    }

    public function verifyVirtualAccount($id){

        // check if the user has a virtual account
        $getVirtualAccount = VitualAccount::where('user_id',$id)
        ->where('type', null)
        ->where('provider','fintava')
        ->where('provider_id','virtual_account')
        ->where('status',1)
        ->where('deleted_at',0)
        ->orderBy('id','DESC')->first();

        if($getVirtualAccount){
            // check if the account has existed for more than 30 minutes
            $resource=new ResourceController;

            $minutesDiff = $resource->addTime($getVirtualAccount->time, 'minutes', 30);


            // check if the virtual has is expired
            if (time() >= $minutesDiff){

                return [
                    'status'=>false,
                    'permanent_account'=>false,
                    'temporary_account'=>false,
                    'message'=>'User temporary account expired'
                ];

            } else {

                return [
                    'status'=>true,
                    'permanent_account'=>false,
                    'temporary_account'=>true,
                    'message'=>'User has a temporary account',
                ];
            }

        } else {
            return [
                'status'=>false,
                'permanent_account'=>false,
                'temporary_account'=>false,
                'message'=>'Virtual account not found'
            ];
        }
    }
}

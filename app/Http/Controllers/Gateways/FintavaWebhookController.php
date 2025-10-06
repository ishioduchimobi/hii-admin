<?php

namespace App\Http\Controllers\GateWay;

use App\Http\Controllers\Business\LicenseController;
use App\Http\Controllers\Controller;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\Transfer;
use App\Models\User;
use App\Models\Wallet\VitualAccount;
use App\Models\Wallet\Wallet;
use Illuminate\Http\Request;

class FintavaWebhookController extends Controller
{

    protected $liveBaseURL = 'https://live.fintavapay.com/api/dev/';
    protected $demoBaseURL = 'https://apifintavapay.com/api/dev/';
    protected $devBaseUrl = 'https://dev.fintavapay.com/api/dev/';

    protected $demoToken = 'live_$2b$05$mW9hvRDH1j80bV9dtngCjOY2kN3m9bZTSG/pBDfww25KEK0u120CS';
    protected $liveToken = 'live_$2b$05$d/OQEbzu96J.QUA9RNOJeezYqr3wQvxjKzO5NO9pPeDQd22Rcgpsi';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {

        // Retrieve the request's body and parse it as JSON
        $input = @file_get_contents("php://input");
        $event = json_decode($input);

        // Do something with $event
        http_response_code(200); // PHP 5.4 or greater

        $event_response =$event->event;

        if($event_response == "VIRTUAL_WALLET_PAYMENT"){

            // $user_id=$event->data->userId;
            $amountPaid =$event->data->amountPaid;
            $reference =$event->data->merchantReference;
            // $session_id=$event->data->sessionID;
            $status=$event->data->status;
            $beneficiary_account_name=$event->data->virtualAcctName;
            $beneficiary_account_number=$event->data->virtualAcctNo;
            $account_name=$event->data->senderAccountName;
            $account_number=$event->data->senderAccountNo;
            $Bank_verification_code=$event->data->reference;
            $sort_code=$event->data->senderBankSortCode;
            $description=$event->data->description;

            // convert the amount paid to number
            $amount = (int) $amountPaid;

            //get the user with the matching account number
            $vitualAccount = VitualAccount::where('account_number', $beneficiary_account_number)->first();
            if(!$vitualAccount){
                exit();
            }

            //get the transaction using the transaction number
            $transaction = Transaction::where('number',$reference)
            ->where('status',0)
            ->where('deleted_at',0)->first();;

            $user_id = $vitualAccount->user_id;

            if($status == "PAID"){
                
                if($transaction){ 
                    
                    // check what the transaction is for
                    if($transaction->type == 'generate_license_key'){
                        $licenseKeyController = new LicenseController();
                        // get the license key using the content id
                        $licenseKey = $licenseKeyController->show($transaction->content_id);

                        if($licenseKey){
                            // generatae the license key
                            // $mainLicense = $licenseKeyController->generateLicenseKey($licenseKey->id);

                            // if($mainLicense == false){
                            //     exit();

                            // } else{

                            //     // activate the license
                            //     $licenseKey->status = 1;
                            //     $licenseKey->save();
                            // }

                            exit();

                        } else{
                            exit();
                        }
                    } else{
                        exit();
                    }
    
                }
                
            } else{

                if($transaction){
                    // check what the transaction is for
                    if($transaction->type == 'generate_license_key'){
                        $licenseKeyController = new LicenseController();
                        // get the license key using the content id
                        $licenseKey = $licenseKeyController->show($transaction->content_id);

                        if($licenseKey){

                            // change the status to false
                            $licenseKey->status = 3;
                            $licenseKey->save();

                            exit();

                        } else{
                            exit();
                        }
                    } else{
                        exit();
                    }
                }
            }

        } else{
            exit();
        }
            
        // return $event;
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
}
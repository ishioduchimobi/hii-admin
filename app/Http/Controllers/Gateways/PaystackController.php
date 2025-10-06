<?php

namespace App\Http\Controllers\Gateways;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaystackController extends Controller
{
    protected $paystackUrl = "https://api.paystack.co/";
    protected $SECRET_TEST_KEY = 'sk_test_ffa3eaef3adc8c7551b9582198857af1c86b018a';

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

    // public function initializeTransactionReciept(){
    public function initializeTransactionReciept($email, $amount, $cancellation_url, $callback_url){

        $url = $this->paystackUrl . "transaction/initialize";

        // $fields = [
        //     'email' => "ishioduemmenuelchimobi@gmail.com",
        //     'amount' => "20000",
        //     'callback_url' => "https://google.com",
        //     'metadata' => ["cancel_action" => "https://google.com"]
        // ];
        $fields = [
            'email' => $email,
            'amount' => $amount , // in kobo
            'callback_url' => $callback_url,
            'metadata' => ["cancel_action" => $cancellation_url],
        ];

        $fields_string = http_build_query($fields);

        $ch = curl_init();
        
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer " . $this->SECRET_TEST_KEY,
            "Cache-Control: no-cache",
        ));
        
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
        
        $response = curl_exec($ch);

        $result=json_decode($response);
  
        // Check for cURL errors
        if (curl_errno($ch)) {

            $error_msg = curl_error($ch);
            curl_close($ch);

            return [
                'status' => false,
                'data' => "cURL Error: " . $error_msg,
                'url' => $url
            ];
        }

        curl_close($ch);

        return $result;

    }

    // public function VerifyPayment() {
    public function verifyPayment($transaction_reference) {
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        // CURLOPT_URL =>  $this->paystackUrl . "transaction/verify/xkwl1bbdqd",
        CURLOPT_URL =>  $this->paystackUrl . "transaction/verify/".rawurlencode($transaction_reference),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer " . $this->SECRET_TEST_KEY,
            "Cache-Control: no-cache",
        ),
        ));
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if($err){
            return [
                'status'=>false,
                'message'=>$err
            ];
        }

        $result=json_decode($response);

        return $result;
    }
}

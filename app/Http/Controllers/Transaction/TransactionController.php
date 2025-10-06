<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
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

    public function transactionByNumber($number){
        $transaction = Transaction::where('number', $number)->where('deleted_at', 0)->first();

        if(!$transaction){
            return false;
        }

        return $transaction;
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
    
    public function transactionNumber() {
        $generatedNumber=$this->generateNumber();
        $transactions=Transaction::where('number',$generatedNumber)->first();
        if($transactions){
            $this->transactionNumber();
        }

        return $generatedNumber;
    }

    public function generateNumber() {
    
        return random_int(11111,99999).random_int(11111,99999);
    }


    public function crypto_rand_secure($min, $max)
    {
        $range = $max - $min;
        if ($range < 1) return $min; // not so random...
        $log = ceil(log($range, 2));
        $bytes = (int) ($log / 8) + 1; // length in bytes
        $bits = (int) $log + 1; // length in bits
        $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
        do {
            $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
            $rnd = $rnd & $filter; // discard irrelevant bits
        } while ($rnd > $range);
        return $min + $rnd;
    }

    public function generateString($length)
    {
        $token = "";
        $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codeAlphabet.= "abcdefghijklmnopqrstuvwxyz";
        $codeAlphabet.= "0123456789";
        $max = strlen($codeAlphabet); // edited

        for ($i=0; $i < $length; $i++) {
            $token .= $codeAlphabet[$this->crypto_rand_secure(0, $max-1)];
        }

        return $token;
    }

    public function generateUUID($length)
    {
        // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
        $data = $data ?? random_bytes($length);
        assert(strlen($data) == 16);

        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function NewTrasaction($channel_id=null,$user_id=null,$trans_to=null,$wallet_id=null,$from_user_id=null,$content_id=null,$amount=null,$type=null,$flag=null,$comment=null) {

        $transaction_number=$this->generateUUID(16);
        
        $transaction= Transaction::create([
            'channel_id'=>$channel_id,
            'user_id'=>$user_id,
            'wallet_id'=>$wallet_id,
            'trans_to'=>$trans_to,
            'from_user_id'=>$from_user_id,
            'content_id'=>$content_id,
            'number'=>$transaction_number,
            'amount'=>$amount,
            'type'=>$type,
            'flag'=>$flag,
            'comment'=>$comment, 
            'date'=>date('Y-m-d'),
            'time'=>time(),
        ]);

        if(!$transaction){
            return false;
        }

        return $transaction;
    }
}

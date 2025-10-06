<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet\Wallet;
use App\Http\Controllers\ResourceController;

class WalletController extends Controller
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
        $result = Wallet::where('user_id', $id)
            ->where('status', 1)
            ->where('deleted_at', 0)
            ->first();

        if ($result) {
            return $result;
        }
        return false;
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

    public function insert($user_id, $name, $currency, $number, $status){

        $result = Wallet::create([
            'user_id'=>$user_id,
            'name'=>$name,
            'currency'=>$currency,
            'number'=>$number,
            'date'=>date('Y-m-d'),
            'time'=>time(),
            'status'=>$status,
        ]);

        return $result;

    }

    public function generateWalletNumber($user_id){
        $ResourcesController = new ResourceController;

        $walletNumber = $ResourcesController->generateNumber($user_id, $length = 10);

        // check if wallet number already exists
        $wallet = Wallet::where('number', $walletNumber)
            ->orderByDesc('id')
            ->first();

        if($wallet){
            // if it exists, generate a new number
            return $this->generateWalletNumber($user_id);
        }

        return $walletNumber;
    }
}

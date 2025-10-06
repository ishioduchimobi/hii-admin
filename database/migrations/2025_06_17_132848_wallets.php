<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wallets', function(Blueprint $table){
            $table->id();
            $table->bigInteger('channel_id', false,false)->nullable();
            $table->bigInteger( 'user_id', false,false);

            $table->string( 'name', 250)->nullable();
            $table->string('currency', 250)->default('NGN');
            $table->bigInteger( 'number', false, false)->nullable();
            $table->decimal('balance',65,2)->default(0.00);
            $table->string( 'pin', 250)->nullable();
            $table->integer( 'pin_active')->default(0);
            $table->date('date');
            $table->string( 'time', 250);
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->timestamps();
        });

        Schema::create('wallet_historys', function(Blueprint $table){
            $table->id();
            $table->bigInteger('channel_id', false,false)->nullable();
            $table->bigInteger( 'user_id', false,false);
            $table->bigInteger('wallet_id', false,false);

            $table->string( 'transaction_type', 250);
            $table->decimal('amount',65,2);
            $table->decimal('previous_balance',65,2);
            $table->decimal('balance',65,2);
            $table->date('date');
            $table->string( 'time', 250);
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('wallet_historys');
    }
};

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('icon', false, false)->nullable();

            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone_number')->unique();
            $table->string('email')->unique();
            $table->integer('phone_number_verified')->default(0);
            $table->integer('email_verified_at')->default(0);
            $table->string('password');
            $table->date('date')->nullable();
            $table->string( 'time', 250)->nullable();
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('user_update_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger( 'user_id', false,false);
            $table->bigInteger('icon', false, false)->nullable();

            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->comment('true, false')->nullable();
            $table->date('date');
            $table->string( 'time', 250);
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->timestamps();
        });

        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger( 'user_id', false,false);
            $table->bigInteger('country_id')->nullable();
            $table->bigInteger('state_id')->nullable();
            $table->bigInteger('city_id')->nullable();

            $table->date('date_of_birth')->nullable();
            $table->date('date');
            $table->string( 'time', 250);
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->timestamps();
        });

        Schema::create('admin_users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('icon', false, false)->nullable();

            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone_number')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->date('date')->nullable();
            $table->string( 'time', 250)->nullable();
            $table->integer( 'log_status')->default(0);
            $table->integer( 'status')->default(0);
            $table->integer( 'deleted_at')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('user_update_logs');
        Schema::dropIfExists('user_details');
        Schema::dropIfExists('admin_users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

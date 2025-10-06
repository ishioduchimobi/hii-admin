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
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('channel_id')->nullable();
            $table->bigInteger('from_user')->nullable();
            $table->bigInteger('to_user')->nullable();
            $table->bigInteger('content_id')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('url')->nullable();
            $table->string('upload_type')->nullable();
            $table->string('upload_sort')->nullable();
            $table->date('date')->nullable();
            $table->bigInteger('time')->nullable();
            $table->string('status')->default(0);
            $table->string('deleted_at')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};

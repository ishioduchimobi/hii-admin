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
        Schema::create('softwares', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('icon', false, false)->nullable();

            $table->string('name');
            $table->string('description');
            $table->string('url')->unique();
            $table->date('date')->nullable();
            $table->string( 'time', 250)->nullable();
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
        Schema::dropIfExists('softwares');
    }
};

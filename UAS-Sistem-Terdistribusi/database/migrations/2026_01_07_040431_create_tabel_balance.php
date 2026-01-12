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
        Schema::create('balance', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // ID user dari sistem marketplace
            $table->integer('amount');
            $table->timestamps();
        });

        Schema::create('balance_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->enum('type', ['debit', 'credit']);
            $table->integer('amount');
            $table->string('reference_id')->nullable(); // ID Order dari Marketplace
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_balance');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0820_cash', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code');
            $table->string('currency_code');
            $table->text('money_note')->nullable();
            $table->date('issued_on')->nullable();
            $table->string('method_name');
            $table->string('money_state');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0820_cash');
    }
};

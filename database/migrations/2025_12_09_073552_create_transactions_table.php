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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->char("coa_code", 3);
            $table->string("coa_name_snapshot");
            $table->string("category_name_snapshot");
            $table->string("description");
            $table->integer("debit")->default(0);
            $table->integer("credit")->default(0);
            $table->timestamps();

            $table->foreign("coa_code")->references("code")->on("master_coas");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_proof')->nullable()->after('payment_method');
            // Tambahkan status 'paid' (sudah dibayar/bukti diupload)
            $table->enum('status', ['pending', 'paid', 'processed', 'shipped', 'completed', 'cancelled'])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_proof');
            $table->enum('status', ['pending', 'processed', 'shipped', 'completed', 'cancelled'])->default('pending')->change();
        });
    }
};

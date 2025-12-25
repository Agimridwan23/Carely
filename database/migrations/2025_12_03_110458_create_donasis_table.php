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
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('campaign_id')->constrained('campaigns')->onDelete('cascade');
    $table->foreignId('donatur_id')->constrained('donaturs')->onDelete('cascade');
    $table->integer('jumlah'); // jumlah uang donasi
    $table->string('metode_bayar')->nullable();
    $table->string('status')->default('pending'); // pending, success, failed
    $table->string('bukti_bayar')->nullable();
    $table->timestamps();
});
    }
};

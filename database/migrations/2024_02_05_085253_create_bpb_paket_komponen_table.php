<?php

use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientProject;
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
        Schema::create('bpb_paket_komponen', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('paket_id', false, true)->nullable()->default(null);
            $table->bigInteger('komponen_id', false, true)->nullable()->default(null);
            $table->integer('jumlah_barang')->default(0);
            $table->timestamps();
            $table->foreign('paket_id')->references('id')->on('bpb_paket')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('komponen_id')->references('id')->on('bpb_master_komponen')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpb_paket_komponen');
    }
};

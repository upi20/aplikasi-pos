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
        Schema::create('bpb_bangsang_paket', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('paket_id', false, true)->nullable()->default(null);
            $table->bigInteger('bangsang_id', false, true)->nullable()->default(null);
            $table->integer('harga')->default(0);
            $table->timestamps();
            $table->foreign('paket_id')->references('id')->on('bpb_paket')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('bangsang_id')->references('id')->on('master_besaran_kapasitas')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpb_bangsang_paket');
    }
};

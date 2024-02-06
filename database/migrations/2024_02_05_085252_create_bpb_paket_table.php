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
        Schema::create('bpb_paket', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('kapasitas_id', false, true)->nullable()->default(null);
            $table->integer('harga_batas_bawah')->default(0);
            $table->text('name')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('kapasitas_id')->references('id')->on('master_besaran_kapasitas')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpb_paket');
    }
};

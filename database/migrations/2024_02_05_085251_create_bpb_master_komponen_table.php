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
        Schema::create("bpb_master_komponen", function (Blueprint $table) {
            $table->id();
            $table->integer('harga_barang')->default(0);
            $table->text('nama_barang')->nullable()->default(null);
            $table->text('satuan')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("bpb_master_komponen");
    }
};

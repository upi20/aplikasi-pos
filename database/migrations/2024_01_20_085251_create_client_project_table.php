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
        Schema::create(ClientProject::tableName, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('client_id', false, true)->nullable()->default(null);
            $table->integer('urutan')->default(0);
            $table->text('title')->nullable()->default(null);
            $table->text('slug')->nullable()->default(null);
            $table->text('foto')->nullable()->default(null);
            $table->text('venue')->nullable()->default(null);
            $table->text('audience')->nullable()->default(null);
            $table->text('content')->nullable()->default(null);
            $table->text('talent')->nullable()->default(null);
            $table->date('date')->nullable()->default(null);
            $table->timestamps();
            $table->foreign('client_id')->references('id')->on(Client::tableName)->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(ClientProject::tableName);
    }
};

<?php

use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientProject;
use App\Models\LandingPage\Form;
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
        Schema::create(Form::tableName, function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable()->default(null);
            $table->text('email')->nullable()->default(null);
            $table->text('phone_number')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Form::tableName);
    }
};

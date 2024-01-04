<?php

use App\Models\Home\Contribution;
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
        Schema::create(Contribution::tableName, function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable()->default(null);
            $table->text('type')->nullable()->default(null);
            $table->text('company')->nullable()->default(null);
            $table->text('industry')->nullable()->default(null);
            $table->text('website_company')->nullable()->default(null);
            $table->text('email')->nullable()->default(null);
            $table->text('whatsapp')->nullable()->default(null);
            $table->text('position')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(Contribution::tableName);
    }
};

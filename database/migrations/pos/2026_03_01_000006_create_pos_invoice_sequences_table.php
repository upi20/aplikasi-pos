<?php

use App\Models\Pos\InvoiceSequence;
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
        Schema::create(InvoiceSequence::tableName, function (Blueprint $table) {
            $table->id();
            $table->string('year_month', 6)->unique()->comment('Format YYYYMM, mis. 202603');
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(InvoiceSequence::tableName);
    }
};

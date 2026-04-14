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
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('patient_name');
            $table->string('drug_name');
            $table->string('dosage');
            $table->integer('quantity');
            $table->date('prescribed_at')->default(now());
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropColumn(['patient_name', 'drug_name', 'dosage', 'quantity', 'prescribed_at', 'status', 'notes']);
        });
    }
};

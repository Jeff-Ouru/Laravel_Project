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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('item_code')->unique();
            $table->text('description')->nullable();
            $table->integer('quantity')->default(0);
            $table->string('unit'); // e.g., "piece", "bottle", "box"
            $table->decimal('unit_price', 10, 2);
            $table->decimal('reorder_level', 10, 2)->default(10);
            $table->date('expiry_date')->nullable();
            $table->string('batch_number')->nullable();
            $table->string('supplier')->nullable();
            $table->string('category'); // e.g., "medication", "equipment", "supplies"
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('item_code');
            $table->index('category');
            $table->index('status');
            $table->index('expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('expiry_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained()->onDelete('cascade');
            $table->string('batch_number')->nullable();
            $table->date('expiry_date');
            $table->enum('status', ['pending', 'disposed'])->default('pending');
            $table->timestamp('disposed_at')->nullable();
            $table->text('disposal_reason')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
            
            $table->index('expiry_date');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('expiry_tracking');
    }
};
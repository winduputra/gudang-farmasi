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
        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->string('unit', 50);
            $table->decimal('price', 15, 2)->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->string('batch_number');
            $table->date('expiry_date');
            $table->enum('category', ['PKD', 'Program', 'Provinsi']);
            $table->string('source')->nullable();
            $table->timestamps();

            $table->unique(['item_id', 'batch_number', 'expiry_date']);
            $table->index(['expiry_date', 'quantity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('document_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);
            $table->string('period', 6);
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
            $table->unique(['type', 'period']);
        });
        Schema::create('incoming_goods', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();
            $table->date('date')->index();
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
        Schema::create('incoming_good_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incoming_good_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('quantity');
            $table->unique(['incoming_good_id', 'item_id']);
        });
        Schema::create('outgoing_goods', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();
            $table->date('date')->index();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('destination');
            $table->text('note')->nullable();
            $table->timestamps();
        });
        Schema::create('outgoing_good_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outgoing_good_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('quantity');
            $table->unique(['outgoing_good_id', 'item_id']);
        });
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();
            $table->date('date')->index();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('system_quantity');
            $table->unsignedBigInteger('physical_quantity');
            $table->bigInteger('difference');
            $table->unique(['stock_opname_id', 'item_id']);
        });
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['IN', 'OUT', 'ADJUSTMENT'])->index();
            $table->string('reference_type', 40);
            $table->unsignedBigInteger('reference_id');
            $table->string('reference_number', 40)->index();
            $table->unsignedBigInteger('quantity_in')->default(0);
            $table->unsignedBigInteger('quantity_out')->default(0);
            $table->unsignedBigInteger('balance');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
            $table->index(['item_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_opname_details');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('outgoing_good_details');
        Schema::dropIfExists('outgoing_goods');
        Schema::dropIfExists('incoming_good_details');
        Schema::dropIfExists('incoming_goods');
        Schema::dropIfExists('document_sequences');
    }
};

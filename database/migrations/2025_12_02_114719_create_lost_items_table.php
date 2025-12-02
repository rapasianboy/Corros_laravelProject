<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lost_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->date('date_found');
            $table->string('location_found');
            $table->enum('status', ['Unclaimed', 'Claimed'])->default('Unclaimed');
            $table->string('found_by')->nullable();
            $table->string('claimant_name')->nullable();
            $table->string('claimant_contact')->nullable();
            $table->unsignedBigInteger('category_id')->nullable(); // FK added in 3rd migration
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lost_items');
    }
};
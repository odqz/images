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
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->foreignId('parent_item_id')->nullable()->constrained('items', 'item_id')->onDelete('cascade');
            $table->string('item_name', 50);
            $table->string('item_path', 400)->nullable();
            $table->enum('item_status', ['public', 'private']);
            $table->date('item_create_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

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
        Schema::create('images', function (Blueprint $table) {
            $table->id('img_id');
            $table->foreignId('folder_id')->constrained('folders', 'folder_id')->onDelete('cascade');
            $table->string('img_name', 50);
            $table->string('img_path', 200)->nullable();
            $table->enum('img_status', ['public', 'private']);
            $table->date('img_create_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};

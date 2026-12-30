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
        Schema::create('folders', function (Blueprint $table) {
            $table->id('folder_id');
            $table->foreignId('parent_id')->nullable()->constrained('folders', 'folder_id')->onDelete('cascade');
            $table->string('folder_name', 50);
            $table->string('folder_path', 200)->nullable();
            $table->enum('folder_status', ['public', 'private']);
            $table->date('folder_create_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folders');
    }
};

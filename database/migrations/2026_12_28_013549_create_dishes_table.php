<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->string('ingredients', 255)->nullable();
            $table->decimal('price', 8, 2);
            $table->string('image_path', 500)->nullable();
            $table->unsignedTinyInteger('prep_minutes')->default(15);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
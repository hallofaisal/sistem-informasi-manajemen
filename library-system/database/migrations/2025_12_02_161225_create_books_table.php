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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 13)->unique();
            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->year('year');
            $table->integer('pages')->nullable();
            $table->string('language')->default('Indonesia');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('barcode')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('shelf_id')->constrained()->onDelete('cascade');
            $table->integer('stock')->default(1);
            $table->integer('available')->default(1);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

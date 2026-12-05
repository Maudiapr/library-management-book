<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('author_books', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_book')
                ->constrained('books', 'id_book')
                ->cascadeOnDelete();

            $table->foreignId('id_author')
                ->constrained('authors', 'id_author')
                ->cascadeOnDelete();

            $table->unique(['id_book', 'id_author']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('author_books');
    }
};

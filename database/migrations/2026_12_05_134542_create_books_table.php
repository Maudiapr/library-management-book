<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id('id_book');

            $table->foreignId('id_category')
                ->constrained('categories', 'id_category')
                ->restrictOnDelete();

            $table->foreignId('id_publisher')
                ->constrained('publishers', 'id_publisher')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('isbn', 20)->unique();
            $table->unsignedSmallInteger('publication_year');
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            $table->string('cover_path')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

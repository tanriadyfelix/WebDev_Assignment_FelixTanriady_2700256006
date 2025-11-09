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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // Kunci Asing (Foreign Keys)
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Menghubungkan ke tabel 'categories'
            $table->foreignId('writer_id')->constrained()->cascadeOnDelete(); // Menghubungkan ke tabel 'writers'

            // Data Artikel
            $table->string('title'); // Judul postingan
            $table->string('slug')->unique(); // Slug untuk URL detail artikel
            $table->text('excerpt'); // Informasi singkat dari materi
            $table->longText('body'); // Materi yang lengkap
            $table->timestamp('published_at')->nullable(); // Tanggal postingan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

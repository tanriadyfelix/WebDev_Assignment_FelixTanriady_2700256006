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
        Schema::create('writers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Nama penulis
            $table->string('slug')->unique(); // Slug untuk URL yang bersih (misal: bia-mecca-annisa)
            $table->string('speciality', 150); // Spesialisasi bidang (misal: Data Science, Interactive Multimedia)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('writers');
    }
};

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
        Schema::create('volunteer_profiles', function (Blueprint $table) {
            $table->id('id_profil_voluntar');
            $table->unsignedBigInteger('id_utilizator')->unique();
            $table->string('nume');
            $table->string('prenume');
            $table->date('data_nasterii');
            $table->string('nr_telefon')->nullable();
            $table->string('imagine')->nullable();
            $table->timestamps();

            $table->foreign('id_utilizator')
              ->references('id_utilizator')
              ->on('users')
              ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_profiles');
    }
};

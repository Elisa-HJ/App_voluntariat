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
        Schema::create('organization_profiles', function (Blueprint $table) {
            $table->id('id_profil_organizatie');
            $table->unsignedBigInteger('id_utilizator')->unique();
            $table->string('denumire');
            $table->string('forma_juridica');
            $table->string('sediu_social');
            $table->string('raf');
            $table->string('cif')->nullable();
            $table->string('cont_bancar')->nullable();
            $table->string('logo')->nullable();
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
        Schema::dropIfExists('organization_profiles');
    }
};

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
        Schema::create('events', function (Blueprint $table) {
            $table->id('id_eveniment');
            $table->string('nume_eveniment');
            $table->text('descriere');
            $table->date('data_start');
            $table->date('data_sfarsit');
            $table->unsignedBigInteger('id_profil_organizatie');
            $table->unsignedBigInteger('id_locatie');
            $table->timestamps();

            $table->foreign('id_profil_organizatie')
                ->references('id_profil_organizatie')
                ->on('organization_profiles')
                ->onDelete('cascade');

            $table->foreign('id_locatie')
                ->references('id_locatie')
                ->on('locations')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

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
        Schema::create('participations', function (Blueprint $table) {
            $table->id('id_participare');
            $table->date('data_participare');
            $table->unsignedBigInteger('id_utilizator');
            $table->unsignedBigInteger('id_eveniment');
            $table->timestamps();

            $table->foreign('id_utilizator')
                  ->references('id_utilizator')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('id_eveniment')
                  ->references('id_eveniment')
                  ->on('events')
                  ->onDelete('cascade');

            $table->unique(['id_utilizator', 'id_eveniment']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participations');
    }
};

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
        Schema::table('volunteer_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('id_insigna')->nullable()->after('imagine');

            $table->foreign('id_insigna')
                ->references('id_insigna')
                ->on('badges')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('volunteer_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('id_insigna')->nullable()->after('imagine');

            $table->foreign('id_insigna')
                ->references('id_insigna')
                ->on('badges')
                ->nullOnDelete();
        });
    }
};

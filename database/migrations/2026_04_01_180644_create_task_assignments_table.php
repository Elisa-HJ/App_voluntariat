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
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id('id_task_assignment');
            $table->unsignedBigInteger('id_task');
            $table->unsignedBigInteger('id_utilizator');
            $table->timestamps();

            $table->foreign('id_task')
                ->references('id_task')
                ->on('tasks')
                ->onDelete('cascade');

            $table->foreign('id_utilizator')
                ->references('id_utilizator')
                ->on('users')
                ->onDelete('cascade');

            $table->unique(['id_task', 'id_utilizator']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_assignments');
    }
};

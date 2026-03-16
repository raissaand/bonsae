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
        Schema::create('participacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos');
            $table->foreignId('atividade_id')->constrained('atividades');
            $table->foreignId('turma_id')->constrained('turmas');
            $table->boolean('presenca');
            $table->decimal('horas', 8, 2);
            $table->decimal('nota', 5, 2);
            $table->text('conceito');
            $table->text('status_avaliacao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participacoes');
    }
};

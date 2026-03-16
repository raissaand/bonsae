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
        Schema::create('solicitacao_relatorios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turma_id')->nullable()->constrained('turmas');
            $table->string('tipo_relatorio'); // desempenho-turma, frequencia-alunos, notas-conceitos, etc.
            $table->string('formato'); // pdf, xlsx
            $table->json('parametros'); // filtros e parâmetros do relatório
            $table->enum('status', ['pendente', 'processando', 'concluido', 'erro'])->default('pendente');
            $table->string('usuario_solicitante')->default('sistema'); // Nome do usuário que solicitou
            $table->text('erro_mensagem')->nullable(); // Mensagem de erro se houver
            $table->integer('progresso')->default(0); // Progresso de 0 a 100
            $table->timestamp('iniciado_em')->nullable();
            $table->timestamp('concluido_em')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitacao_relatorios');
    }
};

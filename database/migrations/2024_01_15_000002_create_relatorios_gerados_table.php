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
        Schema::create('relatorios_gerados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitacao_id')->constrained('solicitacao_relatorios')->onDelete('cascade');
            $table->foreignId('turma_id')->nullable()->constrained('turmas');
            $table->string('tipo_relatorio'); // Tipo do relatório
            $table->string('nome_arquivo'); // Nome do arquivo gerado
            $table->binary('conteudo_arquivo'); // Conteúdo do arquivo como dados binários
            $table->bigInteger('tamanho_bytes')->nullable(); // Tamanho em bytes
            $table->json('metadados')->nullable(); // Metadados adicionais
            $table->timestamp('expirado_em')->nullable(); // Data de expiração do arquivo
            $table->integer('downloads_count')->default(0); // Contador de downloads
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relatorios_gerados');
    }
};

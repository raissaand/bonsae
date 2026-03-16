<?php

namespace App\Jobs;

use App\Models\SolicitacaoRelatorio;
use App\Models\RelatorioGerado;
use App\Services\RelatorioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessarRelatorioJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $solicitacao;

    /**
     * Create a new job instance.
     */
    public function __construct(SolicitacaoRelatorio $solicitacao)
    {
        $this->solicitacao = $solicitacao;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Iniciando processamento do relatório ID: {$this->solicitacao->id}");

            // Atualiza status para processando
            $this->solicitacao->update([
                'status' => 'processando',
                'iniciado_em' => now(),
                'progresso' => 10
            ]);

            // Instancia o serviço de relatórios
            $relatorioService = new RelatorioService();

            // Gera o relatório baseado no tipo
            $arquivoGerado = $relatorioService->gerarRelatorio(
                $this->solicitacao->tipo_relatorio,
                $this->solicitacao->formato,
                $this->solicitacao->parametros
            );

            // Atualiza progresso
            $this->solicitacao->update(['progresso' => 80]);

            // Salva informações do arquivo gerado
            $relatorioGerado = RelatorioGerado::create([
                'solicitacao_id' => $this->solicitacao->id,
                'nome_arquivo' => $arquivoGerado['nome_arquivo'],
                'caminho_arquivo' => $arquivoGerado['caminho_arquivo'],
                'tamanho_arquivo' => $arquivoGerado['tamanho_arquivo'],
                'hash_arquivo' => $arquivoGerado['hash_arquivo'],
                'expirado_em' => now()->addDays(7) // Arquivo expira em 7 dias
            ]);

            // Finaliza o processamento
            $this->solicitacao->update([
                'status' => 'concluido',
                'progresso' => 100,
                'concluido_em' => now()
            ]);

            Log::info("Relatório ID: {$this->solicitacao->id} processado com sucesso");

        } catch (\Exception $e) {
            Log::error("Erro ao processar relatório ID: {$this->solicitacao->id} - " . $e->getMessage());

            // Atualiza status para erro
            $this->solicitacao->update([
                'status' => 'erro',
                'erro_mensagem' => $e->getMessage(),
                'concluido_em' => now()
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Job falhou para relatório ID: {$this->solicitacao->id} - " . $exception->getMessage());

        $this->solicitacao->update([
            'status' => 'erro',
            'erro_mensagem' => $exception->getMessage(),
            'concluido_em' => now()
        ]);
    }
}


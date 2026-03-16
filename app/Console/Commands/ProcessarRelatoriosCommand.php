<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SolicitacaoRelatorio;
use App\Jobs\ProcessarRelatorioJob;

class ProcessarRelatoriosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'relatorios:processar {--limit=10 : Número máximo de relatórios para processar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Processa relatórios pendentes na fila';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');
        
        $this->info("Buscando relatórios pendentes (limite: {$limit})...");

        $solicitacoes = SolicitacaoRelatorio::pendentes()
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();

        if ($solicitacoes->isEmpty()) {
            $this->info('Nenhum relatório pendente encontrado.');
            return 0;
        }

        $this->info("Encontrados {$solicitacoes->count()} relatórios pendentes.");

        $bar = $this->output->createProgressBar($solicitacoes->count());
        $bar->start();

        $processados = 0;
        $erros = 0;

        foreach ($solicitacoes as $solicitacao) {
            try {
                // Dispara o job para processamento
                ProcessarRelatorioJob::dispatch($solicitacao);
                $processados++;
                
                $this->line("\nRelatório ID {$solicitacao->id} enviado para processamento.");
                
            } catch (\Exception $e) {
                $erros++;
                $this->error("\nErro ao processar relatório ID {$solicitacao->id}: " . $e->getMessage());
                
                // Marca como erro
                $solicitacao->update([
                    'status' => 'erro',
                    'erro_mensagem' => $e->getMessage(),
                    'concluido_em' => now()
                ]);
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Processamento concluído:");
        $this->info("- Relatórios processados: {$processados}");
        $this->info("- Erros: {$erros}");

        return 0;
    }
}


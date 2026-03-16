<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RelatorioGerado;
use Illuminate\Support\Facades\Storage;

class LimparRelatoriosExpiradosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'relatorios:limpar-expirados {--dry-run : Apenas mostra o que seria removido}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove relatórios expirados e seus arquivos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('Modo DRY-RUN: Apenas mostrando o que seria removido...');
        }

        $this->info('Buscando relatórios expirados...');

        $relatoriosExpirados = RelatorioGerado::where('expirado_em', '<', now())->get();

        if ($relatoriosExpirados->isEmpty()) {
            $this->info('Nenhum relatório expirado encontrado.');
            return 0;
        }

        $this->info("Encontrados {$relatoriosExpirados->count()} relatórios expirados.");

        $bar = $this->output->createProgressBar($relatoriosExpirados->count());
        $bar->start();

        $removidos = 0;
        $erros = 0;
        $tamanhoLiberado = 0;

        foreach ($relatoriosExpirados as $relatorio) {
            try {
                $tamanhoArquivo = 0;
                
                // Verifica se o arquivo existe e obtém o tamanho
                if (Storage::exists($relatorio->caminho_arquivo)) {
                    $tamanhoArquivo = Storage::size($relatorio->caminho_arquivo);
                    
                    if (!$dryRun) {
                        // Remove o arquivo físico
                        Storage::delete($relatorio->caminho_arquivo);
                    }
                }

                if (!$dryRun) {
                    // Remove o registro do banco
                    $relatorio->delete();
                }

                $removidos++;
                $tamanhoLiberado += $tamanhoArquivo;
                
                $this->line("\nRelatório ID {$relatorio->id} ({$relatorio->nome_arquivo}) " . 
                          ($dryRun ? 'seria removido' : 'removido') . 
                          " - " . $this->formatBytes($tamanhoArquivo));
                
            } catch (\Exception $e) {
                $erros++;
                $this->error("\nErro ao remover relatório ID {$relatorio->id}: " . $e->getMessage());
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Limpeza " . ($dryRun ? 'simulada' : 'concluída') . ":");
        $this->info("- Relatórios " . ($dryRun ? 'que seriam removidos' : 'removidos') . ": {$removidos}");
        $this->info("- Erros: {$erros}");
        $this->info("- Espaço " . ($dryRun ? 'que seria liberado' : 'liberado') . ": " . $this->formatBytes($tamanhoLiberado));

        if ($dryRun) {
            $this->warn('Execute sem --dry-run para realmente remover os arquivos.');
        }

        return 0;
    }

    /**
     * Formata bytes em formato legível
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}


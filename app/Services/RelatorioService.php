<?php

namespace App\Services;

use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turma;
use App\Models\Atividade;
use App\Models\Participacao;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class RelatorioService
{
    /**
     * Gera um relatório baseado no tipo e formato especificados
     */
    public function gerarRelatorio(string $tipoRelatorio, string $formato, array $parametros): array
    {
        $dados = $this->obterDadosRelatorio($tipoRelatorio, $parametros);
        
        if ($formato === 'pdf') {
            return $this->gerarPDF($tipoRelatorio, $dados, $parametros);
        } elseif ($formato === 'xlsx') {
            return $this->gerarExcel($tipoRelatorio, $dados, $parametros);
        }
        
        throw new \InvalidArgumentException("Formato não suportado: {$formato}");
    }

    /**
     * Obtém os dados do relatório baseado no tipo
     */
    private function obterDadosRelatorio(string $tipoRelatorio, array $parametros): array
    {
        switch ($tipoRelatorio) {
            case 'desempenho-turma':
                return $this->obterDadosDesempenhoTurma($parametros);
            case 'frequencia-alunos':
                return $this->obterDadosFrequenciaAlunos($parametros);
            case 'notas-conceitos':
                return $this->obterDadosNotasConceitos($parametros);
            case 'estatisticas-gerais':
                return $this->obterDadosEstatisticasGerais();
            default:
                throw new \InvalidArgumentException("Tipo de relatório não suportado: {$tipoRelatorio}");
        }
    }

    /**
     * Obtém dados para relatório de desempenho da turma
     */
    private function obterDadosDesempenhoTurma(array $parametros): array
    {
        $turmaId = $parametros['turma_id'] ?? null;
        
        if (!$turmaId) {
            throw new \InvalidArgumentException('ID da turma é obrigatório');
        }

        $turma = Turma::find($turmaId);
        if (!$turma) {
            throw new \InvalidArgumentException('Turma não encontrada');
        }

        // Desempenho por aluno
        $desempenhoAlunos = DB::select("
            SELECT
                a.nome as aluno_nome,
                a.email,
                COUNT(p.id) as total_participacoes,
                COUNT(CASE WHEN p.presenca = true THEN 1 END) as total_presencas,
                COALESCE(ROUND(AVG(p.nota)::numeric, 2), 0) as media_nota,
                COALESCE(SUM(p.horas), 0) as total_horas,
                COUNT(CASE WHEN p.status_avaliacao = 'Aprovado' THEN 1 END) as aprovacoes,
                COUNT(CASE WHEN p.status_avaliacao = 'Reprovado' THEN 1 END) as reprovacoes,
                CASE
                    WHEN COUNT(p.id) > 0 THEN ROUND((COUNT(CASE WHEN p.presenca = true THEN 1 END)::numeric * 100.0 / COUNT(p.id)), 2)
                    ELSE 0
                END as taxa_presenca
            FROM alunos a
            LEFT JOIN participacoes p ON a.id = p.aluno_id AND p.turma_id = ?
            WHERE EXISTS (SELECT 1 FROM participacoes WHERE aluno_id = a.id AND turma_id = ?)
            GROUP BY a.id, a.nome, a.email
            ORDER BY media_nota DESC
        ", [$turmaId, $turmaId]);

        // Desempenho por atividade
        $desempenhoAtividades = DB::select("
            SELECT
                at.nome as atividade_nome,
                at.tipo,
                COUNT(p.id) as total_participacoes,
                COUNT(CASE WHEN p.presenca = true THEN 1 END) as presencas,
                COALESCE(ROUND(AVG(p.nota)::numeric, 2), 0) as media_nota,
                COUNT(CASE WHEN p.status_avaliacao = 'Aprovado' THEN 1 END) as aprovacoes,
                COALESCE(ROUND(MIN(p.nota)::numeric, 2), 0) as nota_minima,
                COALESCE(ROUND(MAX(p.nota)::numeric, 2), 0) as nota_maxima
            FROM atividades at
            LEFT JOIN participacoes p ON at.id = p.atividade_id
            WHERE at.turma_id = ?
            GROUP BY at.id, at.nome, at.tipo
            ORDER BY media_nota DESC
        ", [$turmaId]);

        return [
            'turma' => $turma,
            'desempenho_alunos' => $desempenhoAlunos,
            'desempenho_atividades' => $desempenhoAtividades
        ];
    }

    /**
     * Obtém dados para relatório de frequência dos alunos
     */
    private function obterDadosFrequenciaAlunos(array $parametros): array
    {
        $turmaId = $parametros['turma_id'] ?? null;
        $dataInicio = $parametros['data_inicio'] ?? null;
        $dataFim = $parametros['data_fim'] ?? null;

        if (!$turmaId) {
            throw new \InvalidArgumentException('ID da turma é obrigatório');
        }

        $query = "
            SELECT
                a.nome as aluno_nome,
                a.email,
                a.matricula,
                COUNT(p.id) as total_atividades,
                COUNT(CASE WHEN p.presenca = true THEN 1 END) as presencas,
                COUNT(CASE WHEN p.presenca = false THEN 1 END) as faltas,
                CASE
                    WHEN COUNT(p.id) > 0 THEN ROUND((COUNT(CASE WHEN p.presenca = true THEN 1 END)::numeric * 100.0 / COUNT(p.id)), 2)
                    ELSE 0
                END as percentual_presenca
            FROM alunos a
            LEFT JOIN participacoes p ON a.id = p.aluno_id
            WHERE p.turma_id = ?";

        $params = [$turmaId];

        if ($dataInicio && $dataFim) {
            $query .= " AND p.created_at BETWEEN ? AND ?";
            $params[] = $dataInicio;
            $params[] = $dataFim . ' 23:59:59';
        }

        $query .= " GROUP BY a.id, a.nome, a.email, a.matricula
                   ORDER BY percentual_presenca DESC";

        $frequencia = DB::select($query, $params);

        // Calcular estatísticas gerais
        $totalPresencas = array_sum(array_column($frequencia, 'presencas'));
        $totalFaltas = array_sum(array_column($frequencia, 'faltas'));
        $totalAulas = $totalPresencas + $totalFaltas;

        $estatisticas = [
            'total_presencas' => $totalPresencas,
            'total_faltas' => $totalFaltas,
            'percentual_geral' => $totalAulas > 0 ? round(($totalPresencas / $totalAulas) * 100, 2) : 0
        ];

        return [
            'frequencia' => $frequencia,
            'estatisticas' => $estatisticas,
            'turma_id' => $turmaId,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim
        ];
    }

    /**
     * Obtém dados para relatório de notas e conceitos
     */
    private function obterDadosNotasConceitos(array $parametros): array
    {
        $turmaId = $parametros['turma_id'] ?? null;

        if (!$turmaId) {
            throw new \InvalidArgumentException('ID da turma é obrigatório');
        }

        // Distribuição de conceitos
        $distribuicaoConceitos = DB::select("
            SELECT
                COALESCE(conceito, 'Sem conceito') as conceito,
                COUNT(*) as quantidade,
                ROUND((COUNT(*)::numeric * 100.0 / (SELECT COUNT(*) FROM participacoes WHERE turma_id = ?)), 2) as percentual
            FROM participacoes
            WHERE turma_id = ?
            GROUP BY conceito
            ORDER BY conceito
        ", [$turmaId, $turmaId]);

        // Estatísticas de notas por atividade
        $notasPorAtividade = DB::select("
            SELECT
                at.nome as atividade_nome,
                at.tipo,
                COUNT(p.nota) as total_notas,
                COALESCE(ROUND(AVG(p.nota)::numeric, 2), 0) as media_nota,
                COALESCE(ROUND(MIN(p.nota)::numeric, 2), 0) as nota_minima,
                COALESCE(ROUND(MAX(p.nota)::numeric, 2), 0) as nota_maxima
            FROM atividades at
            LEFT JOIN participacoes p ON at.id = p.atividade_id
            WHERE at.turma_id = ?
            GROUP BY at.id, at.nome, at.tipo
            ORDER BY media_nota DESC
        ", [$turmaId]);

        // Notas por aluno
        $notasPorAluno = DB::select("
            SELECT
                a.nome as aluno_nome,
                a.matricula,
                COUNT(p.nota) as total_avaliacoes,
                COALESCE(ROUND(AVG(p.nota)::numeric, 2), 0) as media_geral,
                COALESCE(ROUND(MIN(p.nota)::numeric, 2), 0) as menor_nota,
                COALESCE(ROUND(MAX(p.nota)::numeric, 2), 0) as maior_nota,
                p.conceito as ultimo_conceito
            FROM alunos a
            LEFT JOIN participacoes p ON a.id = p.aluno_id
            WHERE p.turma_id = ?
            GROUP BY a.id, a.nome, a.matricula, p.conceito
            ORDER BY media_geral DESC
        ", [$turmaId]);

        return [
            'distribuicao_conceitos' => $distribuicaoConceitos,
            'notas_por_atividade' => $notasPorAtividade,
            'notas_por_aluno' => $notasPorAluno,
            'turma_id' => $turmaId
        ];
    }

    /**
     * Obtém dados para relatório de estatísticas gerais
     */
    private function obterDadosEstatisticasGerais(): array
    {
        $estatisticas = [
            'total_alunos' => 0,
            'total_professores' => 0,
            'total_turmas' => 0,
            'total_atividades' => 0,
            'total_participacoes' => 0,
            'media_notas' => 0,
            'taxa_presenca' => 0,
            'aprovados' => 0
        ];

        try {
            if (Schema::hasTable('alunos')) {
                $estatisticas['total_alunos'] = Aluno::count();
            }

            if (Schema::hasTable('professores')) {
                $estatisticas['total_professores'] = Professor::count();
            }

            if (Schema::hasTable('turmas')) {
                $estatisticas['total_turmas'] = Turma::count();
            }

            if (Schema::hasTable('atividades')) {
                $estatisticas['total_atividades'] = Atividade::count();
            }

            if (Schema::hasTable('participacoes')) {
                $estatisticas['total_participacoes'] = Participacao::count();
                $estatisticas['media_notas'] = round(Participacao::avg('nota') ?? 0, 2);

                $totalParticipacoes = Participacao::count();
                if ($totalParticipacoes > 0) {
                    $estatisticas['taxa_presenca'] = round(
                        Participacao::where('presenca', true)->count() / $totalParticipacoes * 100, 2
                    );
                }

                $estatisticas['aprovados'] = Participacao::where('status_avaliacao', 'Aprovado')->count();
            }
        } catch (\Exception $e) {
            Log::error('Erro ao buscar estatísticas: ' . $e->getMessage());
        }

        return ['estatisticas' => $estatisticas];
    }

    /**
     * Gera um arquivo PDF
     */
    private function gerarPDF(string $tipoRelatorio, array $dados, array $parametros): array
    {
        $nomeArquivo = $this->gerarNomeArquivo($tipoRelatorio, 'pdf', $parametros);
        $caminhoArquivo = "relatorios/{$nomeArquivo}";

        // Gera o PDF usando a view correspondente
        $pdf = Pdf::loadView("relatorios.pdf.{$tipoRelatorio}", $dados);
        $pdf->setPaper('A4', 'landscape');
        
        // Salva o arquivo
        Storage::put($caminhoArquivo, $pdf->output());

        return [
            'nome_arquivo' => $nomeArquivo,
            'caminho_arquivo' => $caminhoArquivo,
            'tamanho_arquivo' => Storage::size($caminhoArquivo),
            'hash_arquivo' => hash_file('sha256', Storage::path($caminhoArquivo))
        ];
    }

    /**
     * Gera um arquivo Excel
     */
    private function gerarExcel(string $tipoRelatorio, array $dados, array $parametros): array
    {
        $nomeArquivo = $this->gerarNomeArquivo($tipoRelatorio, 'xlsx', $parametros);
        $caminhoArquivo = "relatorios/{$nomeArquivo}";

        // Cria uma exportação Excel temporária
        $export = new class($dados, $tipoRelatorio) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $dados;
            private $tipoRelatorio;

            public function __construct($dados, $tipoRelatorio)
            {
                $this->dados = $dados;
                $this->tipoRelatorio = $tipoRelatorio;
            }

            public function array(): array
            {
                return $this->processarDadosParaExcel();
            }

            private function processarDadosParaExcel(): array
            {
                switch ($this->tipoRelatorio) {
                    case 'desempenho-turma':
                        return $this->processarDesempenhoTurma();
                    case 'frequencia-alunos':
                        return $this->processarFrequenciaAlunos();
                    case 'notas-conceitos':
                        return $this->processarNotasConceitos();
                    case 'estatisticas-gerais':
                        return $this->processarEstatisticasGerais();
                    default:
                        return [];
                }
            }

            private function processarDesempenhoTurma(): array
            {
                $dados = [];
                
                // Cabeçalho
                $dados[] = ['Relatório de Desempenho da Turma'];
                $dados[] = ['Turma: ' . ($this->dados['turma']->nome ?? 'N/A')];
                $dados[] = ['Data de Geração: ' . now()->format('d/m/Y H:i:s')];
                $dados[] = [''];
                
                // Desempenho por aluno
                $dados[] = ['DESEMPENHO POR ALUNO'];
                $dados[] = ['Nome', 'Email', 'Participações', 'Presenças', 'Média', 'Horas', 'Aprovações', 'Reprovações', 'Taxa Presença'];
                
                foreach ($this->dados['desempenho_alunos'] as $aluno) {
                    $dados[] = [
                        $aluno->aluno_nome,
                        $aluno->email,
                        $aluno->total_participacoes,
                        $aluno->total_presencas,
                        $aluno->media_nota,
                        $aluno->total_horas,
                        $aluno->aprovacoes,
                        $aluno->reprovacoes,
                        $aluno->taxa_presenca . '%'
                    ];
                }
                
                $dados[] = [''];
                
                // Desempenho por atividade
                $dados[] = ['DESEMPENHO POR ATIVIDADE'];
                $dados[] = ['Atividade', 'Tipo', 'Participações', 'Presenças', 'Média', 'Aprovações', 'Nota Mín', 'Nota Máx'];
                
                foreach ($this->dados['desempenho_atividades'] as $atividade) {
                    $dados[] = [
                        $atividade->atividade_nome,
                        $atividade->tipo,
                        $atividade->total_participacoes,
                        $atividade->presencas,
                        $atividade->media_nota,
                        $atividade->aprovacoes,
                        $atividade->nota_minima,
                        $atividade->nota_maxima
                    ];
                }
                
                return $dados;
            }

            private function processarFrequenciaAlunos(): array
            {
                $dados = [];
                
                $dados[] = ['Relatório de Frequência dos Alunos'];
                $dados[] = ['Data de Geração: ' . now()->format('d/m/Y H:i:s')];
                $dados[] = [''];
                
                $dados[] = ['FREQUÊNCIA POR ALUNO'];
                $dados[] = ['Nome', 'Email', 'Matrícula', 'Total Atividades', 'Presenças', 'Faltas', 'Percentual Presença'];
                
                foreach ($this->dados['frequencia'] as $freq) {
                    $dados[] = [
                        $freq->aluno_nome,
                        $freq->email,
                        $freq->matricula,
                        $freq->total_atividades,
                        $freq->presencas,
                        $freq->faltas,
                        $freq->percentual_presenca . '%'
                    ];
                }
                
                $dados[] = [''];
                $dados[] = ['ESTATÍSTICAS GERAIS'];
                $dados[] = ['Total Presenças', 'Total Faltas', 'Percentual Geral'];
                $dados[] = [
                    $this->dados['estatisticas']['total_presencas'],
                    $this->dados['estatisticas']['total_faltas'],
                    $this->dados['estatisticas']['percentual_geral'] . '%'
                ];
                
                return $dados;
            }

            private function processarNotasConceitos(): array
            {
                $dados = [];
                
                $dados[] = ['Relatório de Notas e Conceitos'];
                $dados[] = ['Data de Geração: ' . now()->format('d/m/Y H:i:s')];
                $dados[] = [''];
                
                // Distribuição de conceitos
                $dados[] = ['DISTRIBUIÇÃO DE CONCEITOS'];
                $dados[] = ['Conceito', 'Quantidade', 'Percentual'];
                
                foreach ($this->dados['distribuicao_conceitos'] as $conceito) {
                    $dados[] = [
                        $conceito->conceito,
                        $conceito->quantidade,
                        $conceito->percentual . '%'
                    ];
                }
                
                $dados[] = [''];
                
                // Notas por atividade
                $dados[] = ['NOTAS POR ATIVIDADE'];
                $dados[] = ['Atividade', 'Tipo', 'Total Notas', 'Média', 'Nota Mín', 'Nota Máx'];
                
                foreach ($this->dados['notas_por_atividade'] as $atividade) {
                    $dados[] = [
                        $atividade->atividade_nome,
                        $atividade->tipo,
                        $atividade->total_notas,
                        $atividade->media_nota,
                        $atividade->nota_minima,
                        $atividade->nota_maxima
                    ];
                }
                
                return $dados;
            }

            private function processarEstatisticasGerais(): array
            {
                $dados = [];
                
                $dados[] = ['Relatório de Estatísticas Gerais'];
                $dados[] = ['Data de Geração: ' . now()->format('d/m/Y H:i:s')];
                $dados[] = [''];
                
                $dados[] = ['ESTATÍSTICAS'];
                $dados[] = ['Métrica', 'Valor'];
                
                foreach ($this->dados['estatisticas'] as $chave => $valor) {
                    $dados[] = [
                        ucwords(str_replace('_', ' ', $chave)),
                        $valor
                    ];
                }
                
                return $dados;
            }
        };

        // Salva o arquivo Excel
        Excel::store($export, $caminhoArquivo);

        return [
            'nome_arquivo' => $nomeArquivo,
            'caminho_arquivo' => $caminhoArquivo,
            'tamanho_arquivo' => Storage::size($caminhoArquivo),
            'hash_arquivo' => hash_file('sha256', Storage::path($caminhoArquivo))
        ];
    }

    /**
     * Gera um nome único para o arquivo
     */
    private function gerarNomeArquivo(string $tipoRelatorio, string $formato, array $parametros): string
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $hash = substr(md5(serialize($parametros)), 0, 8);
        
        return "relatorio_{$tipoRelatorio}_{$timestamp}_{$hash}.{$formato}";
    }
}


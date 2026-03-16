<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turma;
use App\Models\Atividade;
use App\Models\Participacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RelatorioAcademicoController extends Controller
{
    public function index()
    {
        // Estatísticas gerais com verificação de existência das tabelas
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
            // Verifica se as tabelas existem antes de fazer consultas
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
            \Log::error('Erro ao buscar estatísticas: ' . $e->getMessage());
        }

        return view('relatorios.index', compact('estatisticas'));
    }

    public function desempenhoTurma(Request $request)
    {
        $turmas = collect();
        $turmaId = $request->get('turma') ?? $request->get('turma_id');
        $turma = null;
        $desempenhoAlunos = [];
        $desempenhoAtividades = [];

        try {
            if (Schema::hasTable('turmas')) {
                $turmas = Turma::all();
            }

            if ($turmaId && Schema::hasTable('alunos') && Schema::hasTable('participacoes')) {
                $turma = Turma::find($turmaId);

                if ($turma) {
                    // Desempenho por aluno na turma - compatível com PostgreSQL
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
                        LEFT JOIN participacoes p ON a.id = p.aluno_id AND p.turma_id = $1
                        WHERE EXISTS (SELECT 1 FROM participacoes WHERE aluno_id = a.id AND turma_id = $1)
                        GROUP BY a.id, a.nome, a.email
                        ORDER BY media_nota DESC
                    ", [$turmaId]);

                    if (Schema::hasTable('atividades')) {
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
                            WHERE at.turma_id = $1
                            GROUP BY at.id, at.nome, at.tipo
                            ORDER BY media_nota DESC
                        ", [$turmaId]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erro no relatório de desempenho: ' . $e->getMessage());
        }

        return view('relatorios.desempenho-turma', compact('turmas', 'turma', 'desempenhoAlunos', 'desempenhoAtividades', 'turmaId'));
    }

    public function frequenciaAlunos(Request $request)
    {
        $turmas = collect();
        $turmaId = $request->get('turma') ?? $request->get('turma_id');
        $dataInicio = $request->get('data_inicio');
        $dataFim = $request->get('data_fim');
        $frequencia = [];
        $estatisticas = [
            'total_presencas' => 0,
            'total_faltas' => 0,
            'percentual_geral' => 0
        ];

        try {
            if (Schema::hasTable('turmas')) {
                $turmas = Turma::all();
            }

            if ($turmaId && Schema::hasTable('alunos') && Schema::hasTable('participacoes')) {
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
                    WHERE p.turma_id = $1";

                $params = [$turmaId];
                $paramIndex = 2;

                if ($dataInicio && $dataFim) {
                    $query .= " AND p.created_at BETWEEN $" . $paramIndex . " AND $" . ($paramIndex + 1);
                    $params[] = $dataInicio;
                    $params[] = $dataFim . ' 23:59:59';
                }

                $query .= " GROUP BY a.id, a.nome, a.email, a.matricula
                           ORDER BY percentual_presenca DESC";

                $frequencia = DB::select($query, $params);

                // Calcular estatísticas gerais
                if (!empty($frequencia)) {
                    $totalPresencas = array_sum(array_column($frequencia, 'presencas'));
                    $totalFaltas = array_sum(array_column($frequencia, 'faltas'));
                    $totalAulas = $totalPresencas + $totalFaltas;

                    $estatisticas = [
                        'total_presencas' => $totalPresencas,
                        'total_faltas' => $totalFaltas,
                        'percentual_geral' => $totalAulas > 0 ? round(($totalPresencas / $totalAulas) * 100, 2) : 0
                    ];
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erro no relatório de frequência: ' . $e->getMessage());
        }

        return view('relatorios.frequencia-alunos', compact('turmas', 'frequencia', 'turmaId', 'dataInicio', 'dataFim', 'estatisticas'));
    }

    public function notasConceitos(Request $request)
    {
        $turmas = collect();
        $turmaId = $request->get('turma') ?? $request->get('turma_id');
        $disciplina = $request->get('disciplina');
        $periodo = $request->get('periodo');

        $distribuicaoConceitos = [];
        $notasPorAtividade = [];
        $notasPorAluno = [];

        try {
            if (Schema::hasTable('turmas')) {
                $turmas = Turma::all();
            }

            if ($turmaId && Schema::hasTable('participacoes')) {
                // Distribuição de conceitos
                $distribuicaoConceitos = DB::select("
                    SELECT
                        COALESCE(conceito, 'Sem conceito') as conceito,
                        COUNT(*) as quantidade,
                        ROUND((COUNT(*)::numeric * 100.0 / (SELECT COUNT(*) FROM participacoes WHERE turma_id = $1)), 2) as percentual
                    FROM participacoes
                    WHERE turma_id = $1
                    GROUP BY conceito
                    ORDER BY conceito
                ", [$turmaId]);

                if (Schema::hasTable('atividades')) {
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
                        WHERE at.turma_id = $1
                        GROUP BY at.id, at.nome, at.tipo
                        ORDER BY media_nota DESC
                    ", [$turmaId]);
                }

                if (Schema::hasTable('alunos')) {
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
                        WHERE p.turma_id = $1
                        GROUP BY a.id, a.nome, a.matricula, p.conceito
                        ORDER BY media_geral DESC
                    ", [$turmaId]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erro no relatório de notas: ' . $e->getMessage());
        }

        return view('relatorios.notas-conceito', compact(
            'turmas', 'distribuicaoConceitos', 'notasPorAtividade', 'notasPorAluno', 'turmaId', 'disciplina', 'periodo'
        ));
    }

    public function professorTurmas()
    {
        $professorTurmas = [];

        try {
            if (Schema::hasTable('professores')) {
                $professorTurmas = DB::select("
                    SELECT
                        p.nome as professor_nome,
                        p.email as professor_email,
                        COALESCE(p.departamento, 'Não informado') as departamento,
                        t.nome as turma_nome,
                        COUNT(DISTINCT part.aluno_id) as total_alunos_participantes,
                        COUNT(DISTINCT at.id) as total_atividades,
                        COALESCE(ROUND(AVG(part.nota)::numeric, 2), 0) as media_geral_turma
                    FROM professores p
                    LEFT JOIN professor_turma pt ON p.id = pt.professor_id
                    LEFT JOIN turmas t ON pt.turma_id = t.id
                    LEFT JOIN atividades at ON t.id = at.turma_id
                    LEFT JOIN participacoes part ON at.id = part.atividade_id
                    GROUP BY p.id, p.nome, p.email, p.departamento, t.id, t.nome
                    ORDER BY p.nome, t.nome
                ");
            }
        } catch (\Exception $e) {
            \Log::error('Erro no relatório de professores: ' . $e->getMessage());
        }

        return view('relatorios.professor-turmas', compact('professorTurmas'));
    }

    public function statusAvaliacoes(Request $request)
    {
        $turmas = collect();
        $turmaId = $request->get('turma') ?? $request->get('turma_id');

        $statusPorAluno = [];
        $resumoStatus = (object) [
            'total_aprovados' => 0,
            'total_reprovados' => 0,
            'total_pendentes' => 0,
            'total_avaliacoes' => 0
        ];

        try {
            if (Schema::hasTable('turmas')) {
                $turmas = Turma::all();
            }

            if ($turmaId && Schema::hasTable('alunos') && Schema::hasTable('participacoes')) {
                // Status por aluno
                $statusPorAluno = DB::select("
                    SELECT
                        a.nome as aluno_nome,
                        a.matricula,
                        COUNT(CASE WHEN p.status_avaliacao = 'Aprovado' THEN 1 END) as aprovados,
                        COUNT(CASE WHEN p.status_avaliacao = 'Reprovado' THEN 1 END) as reprovados,
                        COUNT(CASE WHEN p.status_avaliacao = 'Pendente' OR p.status_avaliacao IS NULL THEN 1 END) as pendentes,
                        COUNT(p.id) as total_avaliacoes,
                        COALESCE(ROUND(AVG(p.nota)::numeric, 2), 0) as media_notas
                    FROM alunos a
                    LEFT JOIN participacoes p ON a.id = p.aluno_id
                    WHERE p.turma_id = $1
                    GROUP BY a.id, a.nome, a.matricula
                    ORDER BY aprovados DESC, a.nome
                ", [$turmaId]);

                // Resumo geral
                $resumoStatus = DB::selectOne("
                    SELECT
                        COUNT(CASE WHEN status_avaliacao = 'Aprovado' THEN 1 END) as total_aprovados,
                        COUNT(CASE WHEN status_avaliacao = 'Reprovado' THEN 1 END) as total_reprovados,
                        COUNT(CASE WHEN status_avaliacao = 'Pendente' OR status_avaliacao IS NULL THEN 1 END) as total_pendentes,
                        COUNT(*) as total_avaliacoes
                    FROM participacoes
                    WHERE turma_id = $1
                ", [$turmaId]);
            }
        } catch (\Exception $e) {
            \Log::error('Erro no relatório de status: ' . $e->getMessage());
        }

        return view('relatorios.status-avaliacoes', compact(
            'turmas', 'statusPorAluno', 'resumoStatus', 'turmaId'
        ));
    }

    public function exportarExcel(Request $request)
    {
        $turmaId = $request->get('turma_id') ?? $request->get('turma');
        $tipoRelatorio = $request->get('tipo_relatorio') ?? $request->get('tipo');

        return response()->json([
            'status' => 'success',
            'message' => 'Funcionalidade de exportação será implementada em breve',
            'turma_id' => $turmaId,
            'tipo' => $tipoRelatorio,
            'timestamp' => now()
        ]);
    }
}

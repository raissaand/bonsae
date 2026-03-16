<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolicitacaoRelatorio;
use App\Models\RelatorioGerado;
use App\Jobs\ProcessarRelatorioJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RelatorioAssincronoController extends Controller
{
    /**
     * Solicita a geração de um relatório
     */
    public function solicitarRelatorio(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tipo_relatorio' => 'required|string|in:desempenho-turma,frequencia-alunos,notas-conceitos,estatisticas-gerais',
            'formato' => 'required|string|in:pdf,xlsx',
            'parametros' => 'required|array',
            'parametros.turma_id' => 'required_if:tipo_relatorio,desempenho-turma,frequencia-alunos,notas-conceitos|integer',
            'parametros.data_inicio' => 'nullable|date',
            'parametros.data_fim' => 'nullable|date|after_or_equal:parametros.data_inicio'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Cria a solicitação
            $solicitacao = SolicitacaoRelatorio::create([
                'tipo_relatorio' => $request->tipo_relatorio,
                'formato' => $request->formato,
                'parametros' => $request->parametros,
                'status' => 'pendente',
                'usuario_id' => $request->user()?->id ?? 'sistema',
                'progresso' => 0
            ]);

            // Dispara o job para processamento assíncrono
            ProcessarRelatorioJob::dispatch($solicitacao);

            return response()->json([
                'status' => 'success',
                'message' => 'Solicitação de relatório criada com sucesso',
                'data' => [
                    'id' => $solicitacao->id,
                    'tipo_relatorio' => $solicitacao->tipo_relatorio,
                    'formato' => $solicitacao->formato,
                    'status' => $solicitacao->status,
                    'progresso' => $solicitacao->progresso,
                    'created_at' => $solicitacao->created_at->toISOString()
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao criar solicitação de relatório',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Consulta o status de uma solicitação de relatório
     */
    public function consultarStatus(Request $request, int $id): JsonResponse
    {
        try {
            $solicitacao = SolicitacaoRelatorio::with('relatorioGerado')->find($id);

            if (!$solicitacao) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Solicitação não encontrada'
                ], 404);
            }

            $response = [
                'id' => $solicitacao->id,
                'tipo_relatorio' => $solicitacao->tipo_relatorio,
                'formato' => $solicitacao->formato,
                'status' => $solicitacao->status,
                'progresso' => $solicitacao->progresso,
                'created_at' => $solicitacao->created_at->toISOString(),
                'iniciado_em' => $solicitacao->iniciado_em?->toISOString(),
                'concluido_em' => $solicitacao->concluido_em?->toISOString()
            ];

            // Se há erro, inclui a mensagem
            if ($solicitacao->isErro()) {
                $response['erro_mensagem'] = $solicitacao->erro_mensagem;
            }

            // Se está concluído, inclui informações do arquivo
            if ($solicitacao->isConcluida() && $solicitacao->relatorioGerado) {
                $relatorio = $solicitacao->relatorioGerado;
                
                $response['arquivo'] = [
                    'nome' => $relatorio->nome_arquivo,
                    'tamanho' => $relatorio->getTamanhoFormatado(),
                    'download_url' => url('/api/relatorios/download/' . $relatorio->id),
                    'expirado_em' => $relatorio->expirado_em?->toISOString(),
                    'downloads_count' => $relatorio->downloads_count
                ];
            }

            return response()->json([
                'status' => 'success',
                'data' => $response
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao consultar status da solicitação',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lista todas as solicitações de relatórios
     */
    public function listarSolicitacoes(Request $request): JsonResponse
    {
        try {
            $query = SolicitacaoRelatorio::with('relatorioGerado');

            // Filtros opcionais
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('tipo_relatorio')) {
                $query->where('tipo_relatorio', $request->tipo_relatorio);
            }

            if ($request->has('usuario_id')) {
                $query->where('usuario_id', $request->usuario_id);
            }

            // Paginação
            $perPage = $request->get('per_page', 15);
            $solicitacoes = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $data = $solicitacoes->map(function ($solicitacao) {
                $item = [
                    'id' => $solicitacao->id,
                    'tipo_relatorio' => $solicitacao->tipo_relatorio,
                    'formato' => $solicitacao->formato,
                    'status' => $solicitacao->status,
                    'progresso' => $solicitacao->progresso,
                    'created_at' => $solicitacao->created_at->toISOString(),
                    'concluido_em' => $solicitacao->concluido_em?->toISOString()
                ];

                if ($solicitacao->isConcluida() && $solicitacao->relatorioGerado) {
                    $relatorio = $solicitacao->relatorioGerado;
                    $item['arquivo'] = [
                        'nome' => $relatorio->nome_arquivo,
                        'tamanho' => $relatorio->getTamanhoFormatado(),
                        'download_url' => url('/api/relatorios/download/' . $relatorio->id)
                    ];
                }

                return $item;
            });

            return response()->json([
                'status' => 'success',
                'data' => $data,
                'pagination' => [
                    'current_page' => $solicitacoes->currentPage(),
                    'last_page' => $solicitacoes->lastPage(),
                    'per_page' => $solicitacoes->perPage(),
                    'total' => $solicitacoes->total()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao listar solicitações',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download de um relatório gerado
     */
    public function downloadRelatorio(Request $request, int $id): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        try {
            $relatorio = RelatorioGerado::with('solicitacao')->find($id);

            if (!$relatorio) {
                abort(404, 'Relatório não encontrado');
            }

            // Verifica se o arquivo existe
            if (!$relatorio->arquivoExiste()) {
                abort(404, 'Arquivo não encontrado no servidor');
            }

            // Verifica se o arquivo expirou
            if ($relatorio->isExpirado()) {
                abort(410, 'Arquivo expirado');
            }

            // Incrementa contador de downloads
            $relatorio->incrementDownloads();

            // Retorna o arquivo para download
            return Storage::download(
                $relatorio->caminho_arquivo,
                $relatorio->nome_arquivo
            );

        } catch (\Exception $e) {
            abort(500, 'Erro ao fazer download do arquivo: ' . $e->getMessage());
        }
    }

    /**
     * Cancela uma solicitação de relatório
     */
    public function cancelarSolicitacao(Request $request, int $id): JsonResponse
    {
        try {
            $solicitacao = SolicitacaoRelatorio::find($id);

            if (!$solicitacao) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Solicitação não encontrada'
                ], 404);
            }

            // Só pode cancelar se estiver pendente ou processando
            if (!in_array($solicitacao->status, ['pendente', 'processando'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Solicitação não pode ser cancelada no status atual'
                ], 400);
            }

            $solicitacao->update([
                'status' => 'erro',
                'erro_mensagem' => 'Solicitação cancelada pelo usuário',
                'concluido_em' => now()
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Solicitação cancelada com sucesso'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao cancelar solicitação',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Estatísticas dos relatórios
     */
    public function estatisticas(Request $request): JsonResponse
    {
        try {
            $stats = [
                'total_solicitacoes' => SolicitacaoRelatorio::count(),
                'pendentes' => SolicitacaoRelatorio::pendentes()->count(),
                'processando' => SolicitacaoRelatorio::processando()->count(),
                'concluidas' => SolicitacaoRelatorio::concluidas()->count(),
                'erros' => SolicitacaoRelatorio::where('status', 'erro')->count(),
                'total_downloads' => RelatorioGerado::sum('downloads_count'),
                'arquivos_gerados' => RelatorioGerado::count()
            ];

            // Estatísticas por tipo de relatório
            $stats['por_tipo'] = SolicitacaoRelatorio::selectRaw('tipo_relatorio, COUNT(*) as total')
                ->groupBy('tipo_relatorio')
                ->pluck('total', 'tipo_relatorio')
                ->toArray();

            // Estatísticas por formato
            $stats['por_formato'] = SolicitacaoRelatorio::selectRaw('formato, COUNT(*) as total')
                ->groupBy('formato')
                ->pluck('total', 'formato')
                ->toArray();

            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao obter estatísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lista todas as turmas disponíveis
     */
    public function listarTurmas(): JsonResponse
    {
        try {
            $turmas = \App\Models\Turma::select('id', 'nome')
                ->orderBy('nome')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $turmas
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao listar turmas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}


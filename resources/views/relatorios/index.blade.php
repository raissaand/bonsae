@extends('layouts.app')
@stack('scripts')

@section('title', 'Relatórios Acadêmicos')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-chart-bar"></i> Relatórios Acadêmicos</h1>
            </div>
        </div>
    </div>

    <!-- Cards de Estatísticas Gerais -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Total de Alunos</h5>
                            <h3>{{ number_format($estatisticas['total_alunos']) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Professores</h5>
                            <h3>{{ $estatisticas['total_professores'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Turmas</h5>
                            <h3>{{ $estatisticas['total_turmas'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Atividades</h5>
                            <h3>{{ $estatisticas['total_atividades'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tasks fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards de Métricas Acadêmicas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Participações</h5>
                            <h3>{{ number_format($estatisticas['total_participacoes']) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Média de Notas</h5>
                            <h3>{{ number_format($estatisticas['media_notas'], 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-star fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-purple text-white" style="background-color: #6f42c1 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Taxa de Presença</h5>
                            <h3>{{ number_format($estatisticas['taxa_presenca'], 1) }}%</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white" style="background-color: #fd7e14 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Aprovações</h5>
                            <h3>{{ number_format($estatisticas['aprovados']) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-trophy fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estatísticas dos Relatórios Assíncronos -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-download"></i> Relatórios Assíncronos - Estatísticas</h5>
                </div>
                <div class="card-body">
                    <div class="row" id="stats-relatorios-assincronos">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-file-alt"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total de Solicitações</span>
                                    <span class="info-box-number" id="total-solicitacoes-assincronas">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Concluídos</span>
                                    <span class="info-box-number" id="total-concluidos-assincronos">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-spinner"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Em Processamento</span>
                                    <span class="info-box-number" id="total-processando-assincronos">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-download"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Downloads</span>
                                    <span class="info-box-number" id="total-downloads-assincronos">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu de Relatórios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Relatórios Disponíveis</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line fa-3x mb-3 text-primary"></i>
                                    <h5>Desempenho por Turma</h5>
                                    <p class="text-muted">Análise do desempenho dos alunos por turma</p>
                                    <a href="{{ route('relatorios.desempenho-turma') }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-3x mb-3 text-success"></i>
                                    <h5>Frequência de Alunos</h5>
                                    <p class="text-muted">Relatório de presença dos alunos</p>
                                    <a href="{{ route('relatorios.frequencia-alunos') }}" class="btn btn-success">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-star fa-3x mb-3 text-warning"></i>
                                    <h5>Notas e Conceitos</h5>
                                    <p class="text-muted">Distribuição de notas e conceitos</p>
                                    <a href="{{ route('relatorios.notas-conceitos') }}" class="btn btn-warning">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-chalkboard-teacher fa-3x mb-3 text-info"></i>
                                    <h5>Professores e Turmas</h5>
                                    <p class="text-muted">Relacionamento professores-turmas</p>
                                    <a href="{{ route('relatorios.professor-turmas') }}" class="btn btn-info">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-clipboard-check fa-3x mb-3 text-secondary"></i>
                                    <h5>Status de Avaliações</h5>
                                    <p class="text-muted">Status de aprovação dos alunos</p>
                                    <a href="{{ route('relatorios.status-avaliacoes') }}" class="btn btn-secondary">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-download fa-3x mb-3 text-primary"></i>
                                    <h5>Relatórios Assíncronos</h5>
                                    <p class="text-muted">Gere relatórios em PDF e Excel sem timeout</p>
                                    <a href="{{ route('relatorios.assincronos') }}" class="btn btn-primary">
                                        <i class="fas fa-rocket"></i> Acessar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Carregar estatísticas dos relatórios assíncronos
    carregarEstatisticasAssincronas();
    
    // Atualizar a cada 30 segundos
    setInterval(carregarEstatisticasAssincronas, 30000);
});

function carregarEstatisticasAssincronas() {
    $.get('/api/relatorios/estatisticas')
        .done(function(response) {
            if (response.status === 'success') {
                const data = response.data;
                $('#total-solicitacoes-assincronas').text(data.total_solicitacoes || 0);
                $('#total-concluidos-assincronos').text(data.concluidas || 0);
                $('#total-processando-assincronos').text(data.processando || 0);
                $('#total-downloads-assincronos').text(data.total_downloads || 0);
            }
        })
        .fail(function() {
            console.error('Erro ao carregar estatísticas dos relatórios assíncronos');
        });
}
</script>
@endpush

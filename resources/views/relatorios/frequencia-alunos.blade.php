@extends('layouts.app')
@stack('scripts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Relatório de Frequência dos Alunos</h3>
                        <div class="card-tools">
                            <a href="{{ route('relatorios.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filtros -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="turma">Turma:</label>
                                <select class="form-control" id="turma" name="turma">
                                    <option value="">Todas as turmas</option>
                                    @if(isset($turmas))
                                        @foreach($turmas as $turma)
                                            <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="data_inicio">Data Início:</label>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio">
                            </div>
                            <div class="col-md-3">
                                <label for="data_fim">Data Fim:</label>
                                <input type="date" class="form-control" id="data_fim" name="data_fim">
                            </div>
                            <div class="col-md-3">
                                <label for="status">Status:</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">Todos</option>
                                    <option value="presente">Presente</option>
                                    <option value="falta">Falta</option>
                                    <option value="justificada">Falta Justificada</option>
                                </select>
                            </div>
                        </div>

                        <!-- Estatísticas de frequência -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Presenças</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-danger">
                                    <span class="info-box-icon"><i class="fas fa-user-times"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Faltas</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon"><i class="fas fa-user-clock"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Faltas Justificadas</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">% Frequência</span>
                                        <span class="info-box-number">0%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela de frequência -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Aluno</th>
                                    <th>Matrícula</th>
                                    <th>Turma</th>
                                    <th>Total de Aulas</th>
                                    <th>Presenças</th>
                                    <th>Faltas</th>
                                    <th>Faltas Justificadas</th>
                                    <th>% Frequência</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <i class="fas fa-info-circle"></i>
                                        Selecione os filtros para visualizar os dados de frequência
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Gráfico de frequência -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Gráfico de Frequência por Período</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="frequenciaChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('frequenciaChart').getContext('2d');
                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                        datasets: [{
                            label: '% Frequência',
                            data: [95, 92, 88, 90, 94, 96],
                            borderColor: 'rgb(75, 192, 192)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            tension: 0.1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection

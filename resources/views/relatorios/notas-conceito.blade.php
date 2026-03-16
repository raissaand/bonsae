
@extends('layouts.app')
@stack('scripts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Relatório de Notas e Conceitos</h3>
                        <div class="card-tools">
                            <a href="{{ route('relatorios.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filtros -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="turma">Turma:</label>
                                <select class="form-control" id="turma" name="turma">
                                    <option value="">Selecione uma turma</option>
                                    @if(isset($turmas))
                                        @foreach($turmas as $turma)
                                            <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="disciplina">Disciplina:</label>
                                <select class="form-control" id="disciplina" name="disciplina">
                                    <option value="">Todas as disciplinas</option>
                                    <!-- Adicione as disciplinas aqui -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="periodo">Período:</label>
                                <select class="form-control" id="periodo" name="periodo">
                                    <option value="">Todos os períodos</option>
                                    <option value="1">1º Bimestre</option>
                                    <option value="2">2º Bimestre</option>
                                    <option value="3">3º Bimestre</option>
                                    <option value="4">4º Bimestre</option>
                                </select>
                            </div>
                        </div>

                        <!-- Botões de ação -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <button class="btn btn-primary" id="filtrar">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                                <button class="btn btn-success" id="exportar">
                                    <i class="fas fa-file-excel"></i> Exportar Excel
                                </button>
                            </div>
                        </div>

                        <!-- Tabela de resultados -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Aluno</th>
                                    <th>Matrícula</th>
                                    <th>Turma</th>
                                    <th>Disciplina</th>
                                    <th>1º Bim</th>
                                    <th>2º Bim</th>
                                    <th>3º Bim</th>
                                    <th>4º Bim</th>
                                    <th>Média</th>
                                    <th>Conceito</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- Dados serão carregados via AJAX ou backend -->
                                <tr>
                                    <td colspan="11" class="text-center">
                                        <i class="fas fa-info-circle"></i>
                                        Selecione os filtros e clique em "Filtrar" para visualizar os dados
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Estatísticas -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Aprovados</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Em Recuperação</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-danger">
                                    <span class="info-box-icon"><i class="fas fa-times-circle"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Reprovados</span>
                                        <span class="info-box-number">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-users"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total</span>
                                        <span class="info-box-number">0</span>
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
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const filtrarBtn = document.getElementById('filtrar');
                const exportarBtn = document.getElementById('exportar');

                filtrarBtn.addEventListener('click', function() {
                    // Implementar lógica de filtro
                    console.log('Filtrar dados');
                });

                exportarBtn.addEventListener('click', function() {
                    // Implementar exportação
                    window.location.href = '{{ route("relatorios.exportar-excel") }}';
                });
            });
        </script>
    @endpush
@endsection

@extends('layouts.app')

@section('title', 'Relatórios Assíncronos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-download"></i> Relatórios Assíncronos</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSolicitarRelatorio">
                <i class="fas fa-plus"></i> Solicitar Relatório
            </button>
        </div>
    </div>
</div>

<!-- Cards de Estatísticas -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Total de Solicitações</h5>
                        <h3 id="total-solicitacoes">-</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x"></i>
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
                        <h5>Concluídos</h5>
                        <h3 id="total-concluidos">-</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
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
                        <h5>Em Processamento</h5>
                        <h3 id="total-processando">-</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-spinner fa-2x"></i>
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
                        <h5>Downloads</h5>
                        <h3 id="total-downloads">-</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-download fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-filter"></i> Filtros</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label for="filtro-status">Status:</label>
                        <select id="filtro-status" class="form-control">
                            <option value="">Todos</option>
                            <option value="pendente">Pendente</option>
                            <option value="processando">Processando</option>
                            <option value="concluido">Concluído</option>
                            <option value="erro">Erro</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro-tipo">Tipo:</label>
                        <select id="filtro-tipo" class="form-control">
                            <option value="">Todos</option>
                            <option value="desempenho-turma">Desempenho da Turma</option>
                            <option value="frequencia-alunos">Frequência dos Alunos</option>
                            <option value="notas-conceitos">Notas e Conceitos</option>
                            <option value="estatisticas-gerais">Estatísticas Gerais</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro-formato">Formato:</label>
                        <select id="filtro-formato" class="form-control">
                            <option value="">Todos</option>
                            <option value="pdf">PDF</option>
                            <option value="xlsx">Excel</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button id="btn-filtrar" class="btn btn-primary form-control">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Relatórios -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> Relatórios</h5>
            </div>
            <div class="card-body">
                <div id="loading" class="text-center" style="display: none;">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Carregando...</p>
                </div>
                
                <div id="lista-relatorios">
                    <!-- Lista será carregada via JavaScript -->
                </div>
                
                <div id="paginacao" class="d-flex justify-content-center mt-3">
                    <!-- Paginação será carregada via JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Solicitar Relatório -->
<div class="modal fade" id="modalSolicitarRelatorio" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Solicitar Novo Relatório</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formSolicitarRelatorio">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tipo_relatorio">Tipo de Relatório *</label>
                                <select id="tipo_relatorio" name="tipo_relatorio" class="form-control" required>
                                    <option value="">Selecione...</option>
                                    <option value="desempenho-turma">Desempenho da Turma</option>
                                    <option value="frequencia-alunos">Frequência dos Alunos</option>
                                    <option value="notas-conceitos">Notas e Conceitos</option>
                                    <option value="estatisticas-gerais">Estatísticas Gerais</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="formato">Formato *</label>
                                <select id="formato" name="formato" class="form-control" required>
                                    <option value="">Selecione...</option>
                                    <option value="pdf">PDF</option>
                                    <option value="xlsx">Excel (XLSX)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Parâmetros dinâmicos -->
                    <div id="parametros-container">
                        <!-- Será preenchido via JavaScript baseado no tipo selecionado -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Solicitar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Acompanhar Status -->
<div class="modal fade" id="modalStatus" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-info-circle"></i> Status do Relatório</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="status-content">
                    <!-- Conteúdo será carregado via JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/relatorios-assincronos.js') }}"></script>
@endpush

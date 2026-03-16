@extends('layouts.app')

@section('title', 'Desempenho por Turma')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-chart-line"></i> Desempenho por Turma</h1>
                <a href="{{ route('relatorios.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </div>
    </div>

    <!-- Filtro por Turma -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-filter"></i> Selecionar Turma</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('relatorios.desempenho-turma') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <select name="turma_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">Selecione uma turma</option>
                                    @foreach($turmas as $turma)
                                        <option value="{{ $turma->id }}"
                                            {{ request('turma_id') == $turma->id ? 'selected' : '' }}>
                                            {{ $turma->nome }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(isset($turma) && isset($desempenhoAlunos))
        <!-- Informações da Turma -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Turma: {{ $turma->nome }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-primary">{{ count($desempenhoAlunos) }}</h4>
                                    <small class="text-muted">Alunos Participantes</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-success">{{ count($desempenhoAtividades) }}</h4>
                                    <small class="text-muted">Atividades</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-warning">
                                        {{ number_format(collect($desempenhoAlunos)->avg('media_nota'), 2) }}
                                    </h4>
                                    <small class="text-muted">Média Geral da Turma</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4 class="text-info">
                                        {{ number_format(collect($desempenhoAlunos)->sum('total_presencas') / max(collect($desempenhoAlunos)->sum('total_participacoes'), 1) * 100, 1) }}%
                                    </h4>
                                    <small class="text-muted">Taxa de Presença</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

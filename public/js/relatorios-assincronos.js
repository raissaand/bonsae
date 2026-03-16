/**
 * Sistema de Relatórios Assíncronos - Frontend
 * 
 * Este arquivo contém todas as funcionalidades JavaScript
 * para interação com a API de relatórios assíncronos.
 */

class RelatoriosAssincronos {
    constructor() {
        this.baseUrl = '/api/relatorios';
        this.refreshInterval = 30000; // 30 segundos
        this.intervalId = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.carregarDadosIniciais();
        this.iniciarAutoRefresh();
    }

    bindEvents() {
        // Filtros
        $('#btn-filtrar').click(() => this.carregarRelatorios());
        
        // Formulário de solicitação
        $('#tipo_relatorio').change(() => this.atualizarParametros());
        $('#formSolicitarRelatorio').submit((e) => this.solicitarRelatorio(e));
        
        // Modais
        $('#modalSolicitarRelatorio').on('hidden.bs.modal', () => this.limparFormulario());
        
        // Atalhos de teclado
        $(document).keydown((e) => {
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                this.carregarDadosIniciais();
            }
        });
    }

    carregarDadosIniciais() {
        this.carregarEstatisticas();
        this.carregarRelatorios();
    }

    iniciarAutoRefresh() {
        this.intervalId = setInterval(() => {
            this.carregarEstatisticas();
            this.carregarRelatorios();
        }, this.refreshInterval);
    }

    pararAutoRefresh() {
        if (this.intervalId) {
            clearInterval(this.intervalId);
            this.intervalId = null;
        }
    }

    async carregarEstatisticas() {
        try {
            const response = await fetch(`${this.baseUrl}/estatisticas`);
            const data = await response.json();
            
            if (data.status === 'success') {
                this.atualizarEstatisticas(data.data);
            }
        } catch (error) {
            console.error('Erro ao carregar estatísticas:', error);
        }
    }

    atualizarEstatisticas(stats) {
        $('#total-solicitacoes').text(stats.total_solicitacoes || 0);
        $('#total-concluidos').text(stats.concluidas || 0);
        $('#total-processando').text(stats.processando || 0);
        $('#total-downloads').text(stats.total_downloads || 0);
    }

    async carregarRelatorios(pagina = 1) {
        $('#loading').show();
        $('#lista-relatorios').empty();
        
        const filtros = this.obterFiltros();
        filtros.page = pagina;
        
        try {
            const queryString = new URLSearchParams(filtros).toString();
            const response = await fetch(`${this.baseUrl}/solicitacoes?${queryString}`);
            const data = await response.json();
            
            if (data.status === 'success') {
                this.renderizarRelatorios(data.data);
                this.renderizarPaginacao(data.pagination);
            } else {
                this.mostrarErro('Erro ao carregar relatórios');
            }
        } catch (error) {
            console.error('Erro ao carregar relatórios:', error);
            this.mostrarErro('Erro de conexão ao carregar relatórios');
        } finally {
            $('#loading').hide();
        }
    }

    obterFiltros() {
        return {
            status: $('#filtro-status').val(),
            tipo_relatorio: $('#filtro-tipo').val(),
            formato: $('#filtro-formato').val(),
            per_page: 10
        };
    }

    renderizarRelatorios(relatorios) {
        if (relatorios.length === 0) {
            $('#lista-relatorios').html(`
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                    <p>Nenhum relatório encontrado com os filtros aplicados.</p>
                </div>
            `);
            return;
        }
        
        let html = `
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Tipo</th>
                            <th>Formato</th>
                            <th>Status</th>
                            <th>Progresso</th>
                            <th>Criado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        relatorios.forEach(relatorio => {
            html += this.renderizarLinhaRelatorio(relatorio);
        });
        
        html += '</tbody></table></div>';
        $('#lista-relatorios').html(html);
    }

    renderizarLinhaRelatorio(relatorio) {
        const statusBadge = this.getStatusBadge(relatorio.status);
        const progressoHtml = this.getProgressoHtml(relatorio);
        const acoesHtml = this.getAcoesHtml(relatorio);
        
        return `
            <tr>
                <td><strong>#${relatorio.id}</strong></td>
                <td>${this.getTipoNome(relatorio.tipo_relatorio)}</td>
                <td>${this.getFormatoBadge(relatorio.formato)}</td>
                <td>${statusBadge}</td>
                <td>${progressoHtml}</td>
                <td>${this.formatarData(relatorio.created_at)}</td>
                <td>${acoesHtml}</td>
            </tr>
        `;
    }

    getStatusBadge(status) {
        const badges = {
            'pendente': '<span class="badge badge-secondary"><i class="fas fa-clock"></i> Pendente</span>',
            'processando': '<span class="badge badge-warning"><i class="fas fa-spinner fa-spin"></i> Processando</span>',
            'concluido': '<span class="badge badge-success"><i class="fas fa-check"></i> Concluído</span>',
            'erro': '<span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Erro</span>'
        };
        return badges[status] || status;
    }

    getFormatoBadge(formato) {
        const badges = {
            'pdf': '<span class="badge badge-danger"><i class="fas fa-file-pdf"></i> PDF</span>',
            'xlsx': '<span class="badge badge-success"><i class="fas fa-file-excel"></i> Excel</span>'
        };
        return badges[formato] || formato.toUpperCase();
    }

    getProgressoHtml(relatorio) {
        if (relatorio.status === 'processando') {
            return `
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         style="width: ${relatorio.progresso}%">
                        ${relatorio.progresso}%
                    </div>
                </div>
            `;
        }
        return `${relatorio.progresso}%`;
    }

    getAcoesHtml(relatorio) {
        let html = `
            <button class="btn btn-sm btn-info" onclick="relatoriosApp.verStatus(${relatorio.id})" 
                    title="Ver detalhes">
                <i class="fas fa-info"></i>
            </button>
        `;
        
        if (relatorio.status === 'concluido' && relatorio.arquivo) {
            html += `
                <a href="${relatorio.arquivo.download_url}" 
                   class="btn btn-sm btn-success" 
                   target="_blank" 
                   title="Baixar arquivo">
                    <i class="fas fa-download"></i>
                </a>
            `;
        }
        
        if (relatorio.status === 'pendente' || relatorio.status === 'processando') {
            html += `
                <button class="btn btn-sm btn-warning" 
                        onclick="relatoriosApp.cancelarRelatorio(${relatorio.id})" 
                        title="Cancelar">
                    <i class="fas fa-times"></i>
                </button>
            `;
        }
        
        return html;
    }

    renderizarPaginacao(paginacao) {
        if (paginacao.last_page <= 1) {
            $('#paginacao').empty();
            return;
        }
        
        let html = '<nav><ul class="pagination justify-content-center">';
        
        // Botão anterior
        if (paginacao.current_page > 1) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="relatoriosApp.carregarRelatorios(${paginacao.current_page - 1})">
                        <i class="fas fa-chevron-left"></i> Anterior
                    </a>
                </li>
            `;
        }
        
        // Páginas
        const startPage = Math.max(1, paginacao.current_page - 2);
        const endPage = Math.min(paginacao.last_page, paginacao.current_page + 2);
        
        for (let i = startPage; i <= endPage; i++) {
            const active = i === paginacao.current_page ? 'active' : '';
            html += `
                <li class="page-item ${active}">
                    <a class="page-link" href="#" onclick="relatoriosApp.carregarRelatorios(${i})">
                        ${i}
                    </a>
                </li>
            `;
        }
        
        // Botão próximo
        if (paginacao.current_page < paginacao.last_page) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="relatoriosApp.carregarRelatorios(${paginacao.current_page + 1})">
                        Próximo <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            `;
        }
        
        html += '</ul></nav>';
        $('#paginacao').html(html);
    }

    async carregarTurmas() {
        try {
            const response = await fetch(`${this.baseUrl}/turmas`);
            if (response.ok) {
                const data = await response.json();
                return data.data || [];
            }
        } catch (error) {
            console.error('Erro ao carregar turmas:', error);
        }
        // Fallback com turma padrão
        return [{ id: 1, nome: 'Turma A' }];
    }

    async atualizarParametros() {
        const tipo = $('#tipo_relatorio').val();
        let html = '';
        
        if (tipo === 'desempenho-turma' || tipo === 'frequencia-alunos' || tipo === 'notas-conceitos') {
            // Carregar turmas dinamicamente
            const turmas = await this.carregarTurmas();
            let options = '<option value="">Selecione uma turma...</option>';
            turmas.forEach(turma => {
                options += `<option value="${turma.id}">${turma.nome}</option>`;
            });
            
            html += `
                <div class="form-group">
                    <label for="turma_id">Turma *</label>
                    <select id="turma_id" name="parametros[turma_id]" class="form-control" required>
                        ${options}
                    </select>
                    <small class="form-text text-muted">Selecione a turma para o relatório</small>
                </div>
            `;
        }
        
        if (tipo === 'frequencia-alunos') {
            html += `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="data_inicio">Data Início</label>
                            <input type="date" id="data_inicio" name="parametros[data_inicio]" 
                                   class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="data_fim">Data Fim</label>
                            <input type="date" id="data_fim" name="parametros[data_fim]" 
                                   class="form-control">
                        </div>
                    </div>
                </div>
            `;
        }
        
        if (tipo === 'notas-conceitos') {
            html += `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="disciplina">Disciplina</label>
                            <input type="text" id="disciplina" name="parametros[disciplina]" 
                                   class="form-control" placeholder="Nome da disciplina">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="periodo">Período</label>
                            <input type="text" id="periodo" name="parametros[periodo]" 
                                   class="form-control" placeholder="Ex: 2024.1">
                        </div>
                    </div>
                </div>
            `;
        }
        
        $('#parametros-container').html(html);
    }

    async solicitarRelatorio(e) {
        e.preventDefault();
        
        const formData = this.coletarDadosFormulario();
        
        if (!this.validarFormulario(formData)) {
            return;
        }
        
        const submitBtn = $('#formSolicitarRelatorio button[type="submit"]');
        const originalText = submitBtn.html();
        
        try {
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Enviando...').prop('disabled', true);
            
            const response = await fetch(`${this.baseUrl}/solicitar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalSolicitarRelatorio'));
                modal.hide();
                this.mostrarSucesso('Relatório solicitado com sucesso!');
                this.carregarDadosIniciais();
            } else {
                this.mostrarErro('Erro: ' + data.message);
            }
        } catch (error) {
            console.error('Erro ao solicitar relatório:', error);
            this.mostrarErro('Erro de conexão ao solicitar relatório');
        } finally {
            submitBtn.html(originalText).prop('disabled', false);
        }
    }

    coletarDadosFormulario() {
        const formData = {
            tipo_relatorio: $('#tipo_relatorio').val(),
            formato: $('#formato').val(),
            parametros: { _placeholder: true }
        };
        
        console.log('Dados do formulário:', formData);
        
        // Coletar parâmetros
        $('#parametros-container input, #parametros-container select').each(function() {
            const name = $(this).attr('name');
            if (name && name.startsWith('parametros[')) {
                const key = name.match(/parametros\[(.*?)\]/)[1];
                const value = $(this).val();
                if (value) {
                    formData.parametros[key] = value;
                }
            }
        });
        
        return formData;
    }

    validarFormulario(formData) {
        if (!formData.tipo_relatorio) {
            this.mostrarErro('Selecione o tipo de relatório');
            return false;
        }
        
        if (!formData.formato) {
            this.mostrarErro('Selecione o formato do relatório');
            return false;
        }
        
        // Validações específicas por tipo
        if (['desempenho-turma', 'frequencia-alunos', 'notas-conceitos'].includes(formData.tipo_relatorio)) {
            if (!formData.parametros.turma_id) {
                this.mostrarErro('ID da turma é obrigatório para este tipo de relatório');
                return false;
            }
        }
        
        return true;
    }

    async verStatus(id) {
        try {
            const response = await fetch(`${this.baseUrl}/status/${id}`);
            const data = await response.json();
            
            if (data.status === 'success') {
                this.renderizarModalStatus(data.data);
                $('#modalStatus').modal('show');
            } else {
                this.mostrarErro('Erro ao carregar status do relatório');
            }
        } catch (error) {
            console.error('Erro ao carregar status:', error);
            this.mostrarErro('Erro de conexão ao carregar status');
        }
    }

    renderizarModalStatus(data) {
        let html = `
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-info-circle"></i> Informações Gerais</h6>
                    <table class="table table-sm">
                        <tr><td><strong>ID:</strong></td><td>#${data.id}</td></tr>
                        <tr><td><strong>Tipo:</strong></td><td>${this.getTipoNome(data.tipo_relatorio)}</td></tr>
                        <tr><td><strong>Formato:</strong></td><td>${this.getFormatoBadge(data.formato)}</td></tr>
                        <tr><td><strong>Status:</strong></td><td>${this.getStatusBadge(data.status)}</td></tr>
                        <tr><td><strong>Progresso:</strong></td><td>${data.progresso}%</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-clock"></i> Datas</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Criado em:</strong></td><td>${this.formatarData(data.created_at)}</td></tr>
        `;
        
        if (data.iniciado_em) {
            html += `<tr><td><strong>Iniciado em:</strong></td><td>${this.formatarData(data.iniciado_em)}</td></tr>`;
        }
        
        if (data.concluido_em) {
            html += `<tr><td><strong>Concluído em:</strong></td><td>${this.formatarData(data.concluido_em)}</td></tr>`;
        }
        
        html += '</table></div>';
        
        if (data.erro_mensagem) {
            html += `
                <div class="col-12 mt-3">
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-triangle"></i> Erro</h6>
                        <p class="mb-0">${data.erro_mensagem}</p>
                    </div>
                </div>
            `;
        }
        
        if (data.arquivo) {
            html += `
                <div class="col-12 mt-3">
                    <h6><i class="fas fa-file"></i> Arquivo Gerado</h6>
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <p><strong>Nome:</strong> ${data.arquivo.nome}</p>
                                    <p><strong>Tamanho:</strong> ${data.arquivo.tamanho}</p>
                                    <p><strong>Downloads:</strong> ${data.arquivo.downloads_count}</p>
                                    ${data.arquivo.expirado_em ? `<p><strong>Expira em:</strong> ${this.formatarData(data.arquivo.expirado_em)}</p>` : ''}
                                </div>
                                <div class="col-md-4 text-right">
                                    <a href="${data.arquivo.download_url}" 
                                       class="btn btn-success btn-lg" 
                                       target="_blank">
                                        <i class="fas fa-download"></i><br>
                                        <small>Baixar</small>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        html += '</div>';
        $('#status-content').html(html);
    }

    async cancelarRelatorio(id) {
        if (!confirm('Tem certeza que deseja cancelar este relatório?')) {
            return;
        }
        
        try {
            const response = await fetch(`${this.baseUrl}/cancelar/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                this.mostrarSucesso('Relatório cancelado com sucesso!');
                this.carregarDadosIniciais();
            } else {
                this.mostrarErro('Erro: ' + data.message);
            }
        } catch (error) {
            console.error('Erro ao cancelar relatório:', error);
            this.mostrarErro('Erro de conexão ao cancelar relatório');
        }
    }

    limparFormulario() {
        $('#formSolicitarRelatorio')[0].reset();
        $('#parametros-container').empty();
    }

    // Funções auxiliares
    getTipoNome(tipo) {
        const tipos = {
            'desempenho-turma': 'Desempenho da Turma',
            'frequencia-alunos': 'Frequência dos Alunos',
            'notas-conceitos': 'Notas e Conceitos',
            'estatisticas-gerais': 'Estatísticas Gerais'
        };
        return tipos[tipo] || tipo;
    }

    formatarData(data) {
        return new Date(data).toLocaleString('pt-BR');
    }

    mostrarSucesso(mensagem) {
        this.mostrarNotificacao(mensagem, 'success');
    }

    mostrarErro(mensagem) {
        this.mostrarNotificacao(mensagem, 'error');
    }

    mostrarNotificacao(mensagem, tipo) {
        const alertClass = tipo === 'success' ? 'alert-success' : 'alert-danger';
        const icon = tipo === 'success' ? 'check-circle' : 'exclamation-triangle';
        
        const html = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="fas fa-${icon}"></i> ${mensagem}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `;
        
        $('body').append(html);
        
        setTimeout(() => {
            $('.alert').fadeOut(() => {
                $('.alert').remove();
            });
        }, 5000);
    }
}

// Inicializar quando o documento estiver pronto
$(document).ready(function() {
    window.relatoriosApp = new RelatoriosAssincronos();
});


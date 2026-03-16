# Sistema de Relatórios Assíncronos - Bonsae

## 🎯 Objetivo

Este sistema resolve o problema de timeout ao gerar relatórios com grandes volumes de dados, implementando processamento assíncrono que permite:

- ✅ Processar mais de 20 mil linhas sem falhas
- ✅ Geração de relatórios em segundo plano
- ✅ Download de arquivos PDF e Excel
- ✅ Acompanhamento de status em tempo real
- ✅ Sistema escalável com filas

## 🚀 Instalação e Configuração

### 1. Instalar Dependências

```bash
# Instalar dependências do Composer
composer install

# Instalar dependências adicionais para relatórios
composer require maatwebsite/excel barryvdh/laravel-dompdf
```

### 2. Configurar Banco de Dados

```bash
# Executar migrations
php artisan migrate

# As seguintes tabelas serão criadas:
# - solicitacao_relatorios
# - relatorios_gerados  
# - jobs (para sistema de filas)
```

### 3. Configurar Storage

```bash
# Criar link simbólico para storage público
php artisan storage:link
```

### 4. Configurar Filas

No arquivo `.env`, configure:

```env
QUEUE_CONNECTION=database
```

### 5. Iniciar o Sistema

```bash
# Terminal 1: Servidor web
php artisan serve

# Terminal 2: Worker de filas
php artisan queue:work

# Terminal 3: Processar relatórios (opcional)
php artisan relatorios:processar
```

## 📋 Como Usar

### 1. Solicitar um Relatório

```bash
curl -X POST http://localhost:8000/api/relatorios/solicitar \
  -H "Content-Type: application/json" \
  -d '{
    "tipo_relatorio": "estatisticas-gerais",
    "formato": "pdf",
    "parametros": {}
  }'
```

### 2. Consultar Status

```bash
curl http://localhost:8000/api/relatorios/status/1
```

### 3. Baixar Arquivo

```bash
curl -O http://localhost:8000/api/relatorios/download/1
```

### 4. Teste Automatizado

```bash
php test_api_relatorios.php
```

## 🔧 Comandos Disponíveis

### Processar Relatórios Pendentes

```bash
# Processar até 10 relatórios pendentes
php artisan relatorios:processar

# Processar com limite customizado
php artisan relatorios:processar --limit=5
```

### Limpar Arquivos Expirados

```bash
# Ver o que seria removido
php artisan relatorios:limpar-expirados --dry-run

# Remover arquivos expirados
php artisan relatorios:limpar-expirados
```

## 📊 Tipos de Relatórios

### 1. Estatísticas Gerais
- **Tipo**: `estatisticas-gerais`
- **Parâmetros**: Nenhum
- **Dados**: Total de alunos, professores, turmas, atividades, etc.

### 2. Desempenho da Turma
- **Tipo**: `desempenho-turma`
- **Parâmetros**: `turma_id` (obrigatório)
- **Dados**: Desempenho por aluno e por atividade

### 3. Frequência dos Alunos
- **Tipo**: `frequencia-alunos`
- **Parâmetros**: `turma_id` (obrigatório), `data_inicio`, `data_fim` (opcionais)
- **Dados**: Presenças, faltas e percentuais

### 4. Notas e Conceitos
- **Tipo**: `notas-conceitos`
- **Parâmetros**: `turma_id` (obrigatório)
- **Dados**: Distribuição de conceitos e estatísticas de notas

## 📁 Estrutura de Arquivos

```
API-Bonsae/
├── app/
│   ├── Console/Commands/
│   │   ├── ProcessarRelatoriosCommand.php
│   │   └── LimparRelatoriosExpiradosCommand.php
│   ├── Http/Controllers/Api/
│   │   └── RelatorioAssincronoController.php
│   ├── Jobs/
│   │   └── ProcessarRelatorioJob.php
│   ├── Models/
│   │   ├── SolicitacaoRelatorio.php
│   │   └── RelatorioGerado.php
│   └── Services/
│       └── RelatorioService.php
├── config/
│   └── relatorios.php
├── database/migrations/
│   ├── 2024_01_15_000001_create_solicitacao_relatorios_table.php
│   ├── 2024_01_15_000002_create_relatorios_gerados_table.php
│   └── 2024_01_15_000003_create_jobs_table.php
├── resources/views/relatorios/pdf/
│   ├── desempenho-turma.blade.php
│   ├── frequencia-alunos.blade.php
│   ├── notas-conceitos.blade.php
│   └── estatisticas-gerais.blade.php
├── routes/
│   └── api.php
├── API_RELATORIOS.md
├── test_api_relatorios.php
└── README_RELATORIOS.md
```

## 🔍 Monitoramento

### Logs

Os logs são salvos em `storage/logs/laravel.log` e incluem:

- Início e fim do processamento
- Erros durante a geração
- Estatísticas de performance

### Estatísticas da API

```bash
curl http://localhost:8000/api/relatorios/estatisticas
```

Retorna:
- Total de solicitações
- Status atual das filas
- Downloads realizados
- Distribuição por tipo e formato

## ⚙️ Configurações

### Arquivo `config/relatorios.php`

```php
// Tipos de relatórios disponíveis
'tipos_relatorios' => [...]

// Configurações de armazenamento
'armazenamento' => [
    'disco' => 'public',
    'diretorio' => 'relatorios',
    'dias_expiracao' => 7,
    'tamanho_maximo_mb' => 50
],

// Configurações de processamento
'processamento' => [
    'timeout_segundos' => 300,
    'tentativas_maximas' => 3,
    'chunk_size' => 1000
]
```

## 🚨 Troubleshooting

### Relatório não é processado

1. **Verificar worker de filas**:
   ```bash
   php artisan queue:work --verbose
   ```

2. **Verificar logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Verificar dependências**:
   ```bash
   composer show maatwebsite/excel
   composer show barryvdh/laravel-dompdf
   ```

### Erro de timeout

1. **Aumentar timeout** no arquivo `config/relatorios.php`
2. **Verificar performance** do banco de dados
3. **Otimizar consultas** se necessário

### Arquivo não encontrado

1. **Verificar expiração** do arquivo
2. **Verificar storage**:
   ```bash
   php artisan storage:link
   ls -la storage/app/public/relatorios/
   ```

## 📈 Performance

### Otimizações Implementadas

- **Processamento em chunks** para grandes volumes
- **Consultas otimizadas** com índices apropriados
- **Cache de resultados** quando possível
- **Compressão de arquivos** para reduzir tamanho

### Limites Configurados

- **Máximo 50MB** por arquivo
- **7 dias** de expiração
- **5 processamentos** simultâneos
- **10 solicitações** por usuário por dia

## 🔐 Segurança

- **Validação rigorosa** de parâmetros
- **Controle de acesso** por usuário
- **Expiração automática** de arquivos
- **Logs de auditoria** completos

## 📞 Suporte

Para dúvidas ou problemas:

1. Consulte a documentação completa em `API_RELATORIOS.md`
2. Verifique os logs em `storage/logs/laravel.log`
3. Execute o script de teste: `php test_api_relatorios.php`
4. Consulte as estatísticas: `curl http://localhost:8000/api/relatorios/estatisticas`

---

**Sistema desenvolvido para resolver o problema de timeout na geração de relatórios da Bonsae** 🎯

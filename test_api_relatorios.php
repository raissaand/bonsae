<?php

/**
 * Script de teste para a API de Relatórios Assíncronos
 * 
 * Este script demonstra como usar a API para gerar relatórios
 * e acompanhar o status do processamento.
 */

// Configurações
$baseUrl = 'http://localhost/api/relatorios';
$timeout = 30; // segundos

/**
 * Função para fazer requisições HTTP
 */
function makeRequest($url, $method = 'GET', $data = null) {
    global $timeout;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

/**
 * Função para aguardar o processamento
 */
function waitForCompletion($solicitacaoId, $maxWaitTime = 300) {
    global $baseUrl;
    
    $startTime = time();
    
    echo "Aguardando processamento do relatório ID: {$solicitacaoId}\n";
    
    while ((time() - $startTime) < $maxWaitTime) {
        $response = makeRequest("{$baseUrl}/status/{$solicitacaoId}");
        
        if ($response['code'] === 200) {
            $data = $response['body']['data'];
            $status = $data['status'];
            $progresso = $data['progresso'];
            
            echo "Status: {$status} - Progresso: {$progresso}%\n";
            
            if ($status === 'concluido') {
                echo "✅ Relatório processado com sucesso!\n";
                return $data;
            } elseif ($status === 'erro') {
                echo "❌ Erro no processamento: " . ($data['erro_mensagem'] ?? 'Erro desconhecido') . "\n";
                return $data;
            }
        } else {
            echo "❌ Erro ao consultar status: " . ($response['body']['message'] ?? 'Erro desconhecido') . "\n";
            return null;
        }
        
        sleep(5); // Aguarda 5 segundos antes da próxima consulta
    }
    
    echo "⏰ Timeout aguardando processamento\n";
    return null;
}

/**
 * Função para baixar arquivo
 */
function downloadFile($downloadUrl, $filename) {
    echo "📥 Baixando arquivo: {$filename}\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $downloadUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $fileContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $fileContent) {
        file_put_contents($filename, $fileContent);
        echo "✅ Arquivo baixado com sucesso: {$filename}\n";
        return true;
    } else {
        echo "❌ Erro ao baixar arquivo\n";
        return false;
    }
}

// ========================================
// TESTES DA API
// ========================================

echo "🚀 Iniciando testes da API de Relatórios Assíncronos\n";
echo "================================================\n\n";

// Teste 1: Estatísticas iniciais
echo "📊 1. Consultando estatísticas iniciais...\n";
$response = makeRequest("{$baseUrl}/estatisticas");
if ($response['code'] === 200) {
    $stats = $response['body']['data'];
    echo "   Total de solicitações: {$stats['total_solicitacoes']}\n";
    echo "   Pendentes: {$stats['pendentes']}\n";
    echo "   Processando: {$stats['processando']}\n";
    echo "   Concluídas: {$stats['concluidas']}\n";
    echo "   Erros: {$stats['erros']}\n\n";
} else {
    echo "   ❌ Erro ao consultar estatísticas\n";
    echo "   Código: " . $response['code'] . "\n";
    echo "   Resposta: " . json_encode($response['body']) . "\n\n";
}

// Teste 2: Solicitar relatório de estatísticas gerais (PDF)
echo "📋 2. Solicitando relatório de estatísticas gerais (PDF)...\n";
$response = makeRequest("{$baseUrl}/solicitar", 'POST', [
    'tipo_relatorio' => 'estatisticas-gerais',
    'formato' => 'pdf',
    'parametros' => []
]);

if ($response['code'] === 201) {
    $solicitacao = $response['body']['data'];
    $solicitacaoId = $solicitacao['id'];
    echo "   ✅ Solicitação criada com ID: {$solicitacaoId}\n";
    
    // Aguardar processamento
    $resultado = waitForCompletion($solicitacaoId);
    
    if ($resultado && isset($resultado['arquivo'])) {
        $arquivo = $resultado['arquivo'];
        $filename = "relatorio_estatisticas_gerais.pdf";
        
        // Baixar arquivo
        if (downloadFile($arquivo['download_url'], $filename)) {
            echo "   📁 Arquivo salvo como: {$filename}\n";
        }
    }
} else {
    echo "   ❌ Erro ao solicitar relatório: " . ($response['body']['message'] ?? 'Erro desconhecido') . "\n";
}

echo "\n";

// Teste 3: Solicitar relatório de desempenho (Excel) - simulando com turma_id = 1
echo "📊 3. Solicitando relatório de desempenho da turma (Excel)...\n";
$response = makeRequest("{$baseUrl}/solicitar", 'POST', [
    'tipo_relatorio' => 'desempenho-turma',
    'formato' => 'xlsx',
    'parametros' => [
        'turma_id' => 1
    ]
]);

if ($response['code'] === 201) {
    $solicitacao = $response['body']['data'];
    $solicitacaoId = $solicitacao['id'];
    echo "   ✅ Solicitação criada com ID: {$solicitacaoId}\n";
    
    // Aguardar processamento
    $resultado = waitForCompletion($solicitacaoId);
    
    if ($resultado && isset($resultado['arquivo'])) {
        $arquivo = $resultado['arquivo'];
        $filename = "relatorio_desempenho_turma.xlsx";
        
        // Baixar arquivo
        if (downloadFile($arquivo['download_url'], $filename)) {
            echo "   📁 Arquivo salvo como: {$filename}\n";
        }
    }
} else {
    echo "   ❌ Erro ao solicitar relatório: " . ($response['body']['message'] ?? 'Erro desconhecido') . "\n";
}

echo "\n";

// Teste 4: Listar solicitações
echo "📝 4. Listando solicitações recentes...\n";
$response = makeRequest("{$baseUrl}/solicitacoes?per_page=5");
if ($response['code'] === 200) {
    $solicitacoes = $response['body']['data'];
    echo "   Encontradas " . count($solicitacoes) . " solicitações:\n";
    
    foreach ($solicitacoes as $solicitacao) {
        echo "   - ID: {$solicitacao['id']} | Tipo: {$solicitacao['tipo_relatorio']} | Status: {$solicitacao['status']}\n";
    }
} else {
    echo "   ❌ Erro ao listar solicitações\n";
}

echo "\n";

// Teste 5: Estatísticas finais
echo "📊 5. Consultando estatísticas finais...\n";
$response = makeRequest("{$baseUrl}/estatisticas");
if ($response['code'] === 200) {
    $stats = $response['body']['data'];
    echo "   Total de solicitações: {$stats['total_solicitacoes']}\n";
    echo "   Pendentes: {$stats['pendentes']}\n";
    echo "   Processando: {$stats['processando']}\n";
    echo "   Concluídas: {$stats['concluidas']}\n";
    echo "   Erros: {$stats['erros']}\n";
    echo "   Total de downloads: {$stats['total_downloads']}\n";
} else {
    echo "   ❌ Erro ao consultar estatísticas\n";
}

echo "\n";
echo "🏁 Testes concluídos!\n";
echo "================================================\n";

// Instruções finais
echo "\n📋 INSTRUÇÕES PARA USAR A API:\n";
echo "1. Certifique-se de que o servidor Laravel está rodando\n";
echo "2. Execute as migrations: php artisan migrate\n";
echo "3. Inicie o worker de filas: php artisan queue:work\n";
echo "4. Execute este script: php test_api_relatorios.php\n";
echo "\n📚 Para mais informações, consulte o arquivo API_RELATORIOS.md\n";


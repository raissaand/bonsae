<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configurações do Sistema de Relatórios
    |--------------------------------------------------------------------------
    |
    | Aqui você pode configurar as opções do sistema de relatórios assíncronos
    |
    */

    // Tipos de relatórios disponíveis
    'tipos_relatorios' => [
        'desempenho-turma' => [
            'nome' => 'Desempenho da Turma',
            'descricao' => 'Relatório detalhado do desempenho dos alunos em uma turma específica',
            'parametros_obrigatorios' => ['turma_id'],
            'parametros_opcionais' => ['data_inicio', 'data_fim']
        ],
        'frequencia-alunos' => [
            'nome' => 'Frequência dos Alunos',
            'descricao' => 'Relatório de frequência e presença dos alunos',
            'parametros_obrigatorios' => ['turma_id'],
            'parametros_opcionais' => ['data_inicio', 'data_fim']
        ],
        'notas-conceitos' => [
            'nome' => 'Notas e Conceitos',
            'descricao' => 'Relatório de distribuição de notas e conceitos',
            'parametros_obrigatorios' => ['turma_id'],
            'parametros_opcionais' => ['disciplina', 'periodo']
        ],
        'estatisticas-gerais' => [
            'nome' => 'Estatísticas Gerais',
            'descricao' => 'Relatório com estatísticas gerais do sistema',
            'parametros_obrigatorios' => [],
            'parametros_opcionais' => []
        ]
    ],

    // Formatos disponíveis
    'formatos_disponiveis' => [
        'pdf' => [
            'nome' => 'PDF',
            'descricao' => 'Documento em formato PDF',
            'mime_type' => 'application/pdf'
        ],
        'xlsx' => [
            'nome' => 'Excel',
            'descricao' => 'Planilha em formato Excel',
            'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]
    ],

    // Configurações de armazenamento
    'armazenamento' => [
        'disco' => 'public', // Disco do Laravel para armazenar os arquivos
        'diretorio' => 'relatorios', // Diretório dentro do disco
        'dias_expiracao' => 7, // Dias até o arquivo expirar
        'tamanho_maximo_mb' => 50 // Tamanho máximo do arquivo em MB
    ],

    // Configurações de processamento
    'processamento' => [
        'timeout_segundos' => 300, // 5 minutos
        'tentativas_maximas' => 3,
        'delay_entre_tentativas' => 60, // 1 minuto
        'chunk_size' => 1000 // Tamanho do chunk para processamento de grandes volumes
    ],

    // Configurações de notificação
    'notificacoes' => [
        'enviar_email_conclusao' => false,
        'enviar_email_erro' => false,
        'template_email_conclusao' => 'emails.relatorio-concluido',
        'template_email_erro' => 'emails.relatorio-erro'
    ],

    // Limites de uso
    'limites' => [
        'max_solicitacoes_por_usuario_por_dia' => 10,
        'max_solicitacoes_simultaneas' => 5,
        'max_tamanho_dados_mb' => 100
    ]
];


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Estatísticas Gerais</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .info {
            margin-bottom: 20px;
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
        }
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .section h3 {
            background-color: #333;
            color: white;
            padding: 10px;
            margin: 0 0 15px 0;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #2c5aa0;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .highlight {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Estatísticas Gerais</h1>
    </div>

    <div class="info">
        <strong>Data de Geração:</strong> {{ now()->format('d/m/Y H:i:s') }}<br>
        <strong>Período:</strong> Dados consolidados do sistema
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['total_alunos'] }}</div>
            <div class="stat-label">Total de Alunos</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['total_professores'] }}</div>
            <div class="stat-label">Total de Professores</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['total_turmas'] }}</div>
            <div class="stat-label">Total de Turmas</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['total_atividades'] }}</div>
            <div class="stat-label">Total de Atividades</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['total_participacoes'] }}</div>
            <div class="stat-label">Total de Participações</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ number_format($estatisticas['media_notas'], 2) }}</div>
            <div class="stat-label">Média Geral de Notas</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ number_format($estatisticas['taxa_presenca'], 1) }}%</div>
            <div class="stat-label">Taxa de Presença</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $estatisticas['aprovados'] }}</div>
            <div class="stat-label">Total de Aprovações</div>
        </div>
    </div>

    <div class="section">
        <h3>Detalhamento das Estatísticas</h3>
        <table>
            <thead>
                <tr>
                    <th>Métrica</th>
                    <th>Valor</th>
                    <th>Descrição</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Total de Alunos</strong></td>
                    <td>{{ $estatisticas['total_alunos'] }}</td>
                    <td>Número total de alunos cadastrados no sistema</td>
                </tr>
                <tr>
                    <td><strong>Total de Professores</strong></td>
                    <td>{{ $estatisticas['total_professores'] }}</td>
                    <td>Número total de professores cadastrados no sistema</td>
                </tr>
                <tr>
                    <td><strong>Total de Turmas</strong></td>
                    <td>{{ $estatisticas['total_turmas'] }}</td>
                    <td>Número total de turmas ativas no sistema</td>
                </tr>
                <tr>
                    <td><strong>Total de Atividades</strong></td>
                    <td>{{ $estatisticas['total_atividades'] }}</td>
                    <td>Número total de atividades cadastradas</td>
                </tr>
                <tr>
                    <td><strong>Total de Participações</strong></td>
                    <td>{{ $estatisticas['total_participacoes'] }}</td>
                    <td>Número total de participações registradas</td>
                </tr>
                <tr>
                    <td><strong>Média Geral de Notas</strong></td>
                    <td>{{ number_format($estatisticas['media_notas'], 2) }}</td>
                    <td>Média aritmética de todas as notas registradas</td>
                </tr>
                <tr>
                    <td><strong>Taxa de Presença</strong></td>
                    <td>{{ number_format($estatisticas['taxa_presenca'], 2) }}%</td>
                    <td>Percentual de presenças em relação ao total de participações</td>
                </tr>
                <tr>
                    <td><strong>Total de Aprovações</strong></td>
                    <td>{{ $estatisticas['aprovados'] }}</td>
                    <td>Número total de avaliações com status "Aprovado"</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="highlight">
        <strong>Observações:</strong><br>
        • As estatísticas são calculadas com base em todos os dados disponíveis no sistema.<br>
        • A taxa de presença é calculada considerando todas as participações registradas.<br>
        • A média de notas considera apenas participações com notas válidas.<br>
        • Os dados são atualizados em tempo real conforme novas informações são inseridas.
    </div>

    <div class="footer">
        Relatório gerado automaticamente pelo Sistema Bonsae em {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>


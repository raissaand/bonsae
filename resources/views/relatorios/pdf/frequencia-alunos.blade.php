<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Frequência dos Alunos</title>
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
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }
        .stat-item {
            text-align: center;
            background-color: #e8f4f8;
            padding: 15px;
            border-radius: 5px;
            flex: 1;
            margin: 0 5px;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #2c5aa0;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .status-bom { color: #28a745; font-weight: bold; }
        .status-medio { color: #ffc107; font-weight: bold; }
        .status-ruim { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Frequência dos Alunos</h1>
    </div>

    <div class="info">
        <strong>Data de Geração:</strong> {{ now()->format('d/m/Y H:i:s') }}<br>
        @if(isset($data_inicio) && isset($data_fim))
        <strong>Período:</strong> {{ \Carbon\Carbon::parse($data_inicio)->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($data_fim)->format('d/m/Y') }}<br>
        @endif
        <strong>Total de Alunos:</strong> {{ count($frequencia) }}
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ $estatisticas['total_presencas'] }}</div>
            <div class="stat-label">Total Presenças</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $estatisticas['total_faltas'] }}</div>
            <div class="stat-label">Total Faltas</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format($estatisticas['percentual_geral'], 1) }}%</div>
            <div class="stat-label">Taxa Geral</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ count($frequencia) }}</div>
            <div class="stat-label">Alunos</div>
        </div>
    </div>

    <div class="section">
        <h3>Frequência por Aluno</h3>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Matrícula</th>
                    <th>Total Atividades</th>
                    <th>Presenças</th>
                    <th>Faltas</th>
                    <th>Percentual Presença</th>
                </tr>
            </thead>
            <tbody>
                @foreach($frequencia as $freq)
                <tr>
                    <td>{{ $freq->aluno_nome }}</td>
                    <td>{{ $freq->email }}</td>
                    <td>{{ $freq->matricula }}</td>
                    <td>{{ $freq->total_atividades }}</td>
                    <td>{{ $freq->presencas }}</td>
                    <td>{{ $freq->faltas }}</td>
                    <td class="@if($freq->percentual_presenca >= 80) status-bom @elseif($freq->percentual_presenca >= 60) status-medio @else status-ruim @endif">
                        {{ number_format($freq->percentual_presenca, 1) }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Resumo Estatístico</h3>
        <table>
            <thead>
                <tr>
                    <th>Métrica</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total de Presenças</td>
                    <td>{{ $estatisticas['total_presencas'] }}</td>
                </tr>
                <tr>
                    <td>Total de Faltas</td>
                    <td>{{ $estatisticas['total_faltas'] }}</td>
                </tr>
                <tr>
                    <td>Percentual Geral de Presença</td>
                    <td class="@if($estatisticas['percentual_geral'] >= 80) status-bom @elseif($estatisticas['percentual_geral'] >= 60) status-medio @else status-ruim @endif">
                        {{ number_format($estatisticas['percentual_geral'], 2) }}%
                    </td>
                </tr>
                <tr>
                    <td>Total de Alunos</td>
                    <td>{{ count($frequencia) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Relatório gerado automaticamente pelo Sistema Bonsae em {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Desempenho da Turma</title>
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
        .header h2 {
            margin: 10px 0 0 0;
            color: #666;
            font-size: 18px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Desempenho da Turma</h1>
        <h2>{{ $turma->nome ?? 'Turma não especificada' }}</h2>
    </div>

    <div class="info">
        <strong>Data de Geração:</strong> {{ now()->format('d/m/Y H:i:s') }}<br>
        <strong>Turma:</strong> {{ $turma->nome ?? 'N/A' }}<br>
        <strong>Total de Alunos:</strong> {{ count($desempenho_alunos) }}<br>
        <strong>Total de Atividades:</strong> {{ count($desempenho_atividades) }}
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ count($desempenho_alunos) }}</div>
            <div class="stat-label">Alunos</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ count($desempenho_atividades) }}</div>
            <div class="stat-label">Atividades</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format(collect($desempenho_alunos)->avg('media_nota'), 1) }}</div>
            <div class="stat-label">Média Geral</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format(collect($desempenho_alunos)->avg('taxa_presenca'), 1) }}%</div>
            <div class="stat-label">Taxa Presença</div>
        </div>
    </div>

    <div class="section">
        <h3>Desempenho por Aluno</h3>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Participações</th>
                    <th>Presenças</th>
                    <th>Média</th>
                    <th>Horas</th>
                    <th>Aprovações</th>
                    <th>Reprovações</th>
                    <th>Taxa Presença</th>
                </tr>
            </thead>
            <tbody>
                @foreach($desempenho_alunos as $aluno)
                <tr>
                    <td>{{ $aluno->aluno_nome }}</td>
                    <td>{{ $aluno->email }}</td>
                    <td>{{ $aluno->total_participacoes }}</td>
                    <td>{{ $aluno->total_presencas }}</td>
                    <td>{{ number_format($aluno->media_nota, 2) }}</td>
                    <td>{{ $aluno->total_horas }}</td>
                    <td>{{ $aluno->aprovacoes }}</td>
                    <td>{{ $aluno->reprovacoes }}</td>
                    <td>{{ number_format($aluno->taxa_presenca, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Desempenho por Atividade</h3>
        <table>
            <thead>
                <tr>
                    <th>Atividade</th>
                    <th>Tipo</th>
                    <th>Participações</th>
                    <th>Presenças</th>
                    <th>Média</th>
                    <th>Aprovações</th>
                    <th>Nota Mín</th>
                    <th>Nota Máx</th>
                </tr>
            </thead>
            <tbody>
                @foreach($desempenho_atividades as $atividade)
                <tr>
                    <td>{{ $atividade->atividade_nome }}</td>
                    <td>{{ $atividade->tipo }}</td>
                    <td>{{ $atividade->total_participacoes }}</td>
                    <td>{{ $atividade->presencas }}</td>
                    <td>{{ number_format($atividade->media_nota, 2) }}</td>
                    <td>{{ $atividade->aprovacoes }}</td>
                    <td>{{ number_format($atividade->nota_minima, 2) }}</td>
                    <td>{{ number_format($atividade->nota_maxima, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Relatório gerado automaticamente pelo Sistema Bonsae em {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>


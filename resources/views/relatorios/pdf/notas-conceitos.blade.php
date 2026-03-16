<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Notas e Conceitos</title>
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
        .conceito-excelente { color: #28a745; font-weight: bold; }
        .conceito-bom { color: #17a2b8; font-weight: bold; }
        .conceito-regular { color: #ffc107; font-weight: bold; }
        .conceito-ruim { color: #dc3545; font-weight: bold; }
        .conceito-sem { color: #6c757d; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Notas e Conceitos</h1>
    </div>

    <div class="info">
        <strong>Data de Geração:</strong> {{ now()->format('d/m/Y H:i:s') }}<br>
        <strong>Total de Conceitos:</strong> {{ count($distribuicao_conceitos) }}<br>
        <strong>Total de Atividades:</strong> {{ count($notas_por_atividade) }}<br>
        <strong>Total de Alunos:</strong> {{ count($notas_por_aluno) }}
    </div>

    <div class="section">
        <h3>Distribuição de Conceitos</h3>
        <table>
            <thead>
                <tr>
                    <th>Conceito</th>
                    <th>Quantidade</th>
                    <th>Percentual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distribuicao_conceitos as $conceito)
                <tr>
                    <td class="@if($conceito->conceito == 'Excelente') conceito-excelente @elseif($conceito->conceito == 'Bom') conceito-bom @elseif($conceito->conceito == 'Regular') conceito-regular @elseif($conceito->conceito == 'Ruim') conceito-ruim @else conceito-sem @endif">
                        {{ $conceito->conceito }}
                    </td>
                    <td>{{ $conceito->quantidade }}</td>
                    <td>{{ number_format($conceito->percentual, 2) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Estatísticas de Notas por Atividade</h3>
        <table>
            <thead>
                <tr>
                    <th>Atividade</th>
                    <th>Tipo</th>
                    <th>Total Notas</th>
                    <th>Média</th>
                    <th>Nota Mínima</th>
                    <th>Nota Máxima</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notas_por_atividade as $atividade)
                <tr>
                    <td>{{ $atividade->atividade_nome }}</td>
                    <td>{{ $atividade->tipo }}</td>
                    <td>{{ $atividade->total_notas }}</td>
                    <td>{{ number_format($atividade->media_nota, 2) }}</td>
                    <td>{{ number_format($atividade->nota_minima, 2) }}</td>
                    <td>{{ number_format($atividade->nota_maxima, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Notas por Aluno</h3>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Matrícula</th>
                    <th>Total Avaliações</th>
                    <th>Média Geral</th>
                    <th>Menor Nota</th>
                    <th>Maior Nota</th>
                    <th>Último Conceito</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notas_por_aluno as $aluno)
                <tr>
                    <td>{{ $aluno->aluno_nome }}</td>
                    <td>{{ $aluno->matricula }}</td>
                    <td>{{ $aluno->total_avaliacoes }}</td>
                    <td>{{ number_format($aluno->media_geral, 2) }}</td>
                    <td>{{ number_format($aluno->menor_nota, 2) }}</td>
                    <td>{{ number_format($aluno->maior_nota, 2) }}</td>
                    <td class="@if($aluno->ultimo_conceito == 'Excelente') conceito-excelente @elseif($aluno->ultimo_conceito == 'Bom') conceito-bom @elseif($aluno->ultimo_conceito == 'Regular') conceito-regular @elseif($aluno->ultimo_conceito == 'Ruim') conceito-ruim @else conceito-sem @endif">
                        {{ $aluno->ultimo_conceito ?? 'Sem conceito' }}
                    </td>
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


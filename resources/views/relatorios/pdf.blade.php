<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Movimentações — 13º BAEP</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: "Times New Roman", serif;
            font-size: 10px;
            color: #000;
            padding: 25px 35px;
        }

        /* ── Cabeçalho institucional ── */
        .header {
            text-align: center;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .header img {
            width: 320px;
            margin-bottom: 6px;
        }
        .header .tagline {
            font-size: 9px;
            font-style: italic;
            margin-bottom: 8px;
        }
        .header .unidade {
            font-family: "Times New Roman", serif;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .header .subtitulo {
            font-family: "Times New Roman", serif;
            font-size: 18px;
            font-weight: bold;
            margin-top: 4px;
        }

        /* ── Filtros ── */
        .filtros {
            border: 1px solid #ccc;
            border-left: 3px solid #000;
            padding: 5px 10px;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .filtros strong { font-weight: bold; }

        /* ── Cards de totais ── */
        .totais {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .totais .card {
            display: table-cell;
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
        }
        .totais .card .num {
            font-size: 18px;
            font-weight: bold;
        }
        .totais .card .lbl {
            font-size: 14px;
        }

        /* ── Tabela de movimentações ── */
        table.movimentacoes {
            width: 100%;
            border-collapse: collapse;
        }
        table.movimentacoes thead tr {
            background: #6c757d;
            color: #fff;
        }
        table.movimentacoes thead th {
            padding: 6px 8px;
            text-align: left;
            font-size: 20px;
            border: 1px solid #6c757d;
        }
        table.movimentacoes tbody tr:nth-child(even) {
            background: #f5f5f5;
        }
        table.movimentacoes tbody td {
            padding: 5px 8px;
            font-size: 16px;
            border: 1px solid #ddd;
        }

        /* ── Badges ── */
        .badge-entrada  { background: #198754; color: #fff; padding: 1px 5px; border-radius: 3px; font-size: 14px; }
        .badge-saida    { background: #0d6efd; color: #fff; padding: 1px 5px; border-radius: 3px; font-size: 14px; }
        .badge-concluida { background: #198754; color: #fff; padding: 1px 5px; border-radius: 3px; font-size: 14px; }
        .badge-pendente  { background: #e6a800; color: #000; padding: 1px 5px; border-radius: 3px; font-size: 14px; }
        .badge-cancelada { background: #6c757d; color: #fff; padding: 1px 5px; border-radius: 3px; font-size: 14px; }

        /* ── Rodapé ── */
        .footer {
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            font-size: 12px;
            font-family: "Times New Roman", serif;
            color: #000000;
            text-align: center;
        }
    </style>
</head>
<body>

@php
    $logoPath   = public_path('images/logo_pm.png');
    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;
@endphp

{{-- ── CABEÇALHO INSTITUCIONAL ── --}}
<div class="header">
    @if($logoBase64)
        <img src="{{ $logoBase64 }}" alt="Logo PM SP">
    @endif
    <div class="unidade">Décimo Terceiro Batalhão de Ações Especiais de Polícia</div>
    <div class="subtitulo">Relatório de Movimentações de Estoque</div>
</div>

{{-- ── FILTROS APLICADOS ── --}}
@if(array_filter($filtros ?? []))
<div class="filtros">
    <strong>Filtros aplicados:</strong>
    @if(!empty($filtros['dataInicio'])) de {{ \Carbon\Carbon::parse($filtros['dataInicio'])->format('d/m/Y') }} @endif
    @if(!empty($filtros['dataFim'])) até {{ \Carbon\Carbon::parse($filtros['dataFim'])->format('d/m/Y') }} @endif
    @if(!empty($filtros['tipoMovimentacao'])) &nbsp;|&nbsp; Tipo: {{ $filtros['tipoMovimentacao'] }} @endif
    @if(!empty($filtros['status'])) &nbsp;|&nbsp; Status: {{ $filtros['status'] }} @endif
</div>
@endif

{{-- ── TOTAIS ── --}}
<div class="totais">
    <div class="card">
        <div class="num">{{ $movimentacoes->count() }}</div>
        <div class="lbl">Total</div>
    </div>
    <div class="card">
        <div class="num">{{ $movimentacoes->where('tipoMovimentacao','ENTRADA')->count() }}</div>
        <div class="lbl">Entradas</div>
    </div>
    <div class="card">
        <div class="num">{{ $movimentacoes->where('tipoMovimentacao','SAIDA')->count() }}</div>
        <div class="lbl">Saídas</div>
    </div>
    <div class="card">
        <div class="num">{{ $movimentacoes->where('statusMovimentacao','CONCLUIDA')->count() }}</div>
        <div class="lbl">Concluídas</div>
    </div>
    <div class="card">
        <div class="num">{{ $movimentacoes->where('statusMovimentacao','PENDENTE')->count() }}</div>
        <div class="lbl">Pendentes</div>
    </div>
    <div class="card">
        <div class="num">{{ $movimentacoes->where('statusMovimentacao','CANCELADA')->count() }}</div>
        <div class="lbl">Canceladas</div>
    </div>
</div>

{{-- ── TABELA ── --}}
<table class="movimentacoes">
    <thead>
        <tr>
            <th>#</th>
            <th>Tipo</th>
            <th>Material</th>
            <th>Categoria</th>
            <th>Qtd</th>
            <th>Operador</th>
            <th>Recebido por</th>
            <th>Status</th>
            <th>Observação</th>
        </tr>
    </thead>
    <tbody>
        @forelse($movimentacoes as $mov)
        <tr>
            <td>{{ str_pad($mov->idMovimentacao, 3, '0', STR_PAD_LEFT) }}</td>
            <td>
                @if($mov->tipoMovimentacao === 'ENTRADA')
                    <span class="badge-entrada">Entrada</span>
                @else
                    <span class="badge-saida">Saída</span>
                @endif
            </td>
            <td>{{ $mov->material->nomeMaterial ?? '—' }}</td>
            <td>{{ $mov->material->categoria->nomeCategoria ?? '—' }}</td>
            <td>{{ $mov->quantidadeMovimentacao }}</td>
            <td>{{ $mov->usuario->nomeUsuario ?? '—' }}</td>
            <td>{{ $mov->usuarioRetirada->nomeUsuario ?? '—' }}</td>
            <td>
                @if($mov->statusMovimentacao === 'CONCLUIDA')
                    <span class="badge-concluida">Concluída</span>
                @elseif($mov->statusMovimentacao === 'PENDENTE')
                    <span class="badge-pendente">Pendente</span>
                @else
                    <span class="badge-cancelada">Cancelada</span>
                @endif
            </td>
            <td>{{ $mov->observacaoMovimentacao ?? '—' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9" style="text-align:center;padding:12px;">
                Nenhuma movimentação encontrada.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ── RODAPÉ ── --}}
<div class="footer">
    Período:
    {{ !empty($filtros['dataInicio']) ? \Carbon\Carbon::parse($filtros['dataInicio'])->format('d/m/Y') : 'Todos' }}
    até
    {{ !empty($filtros['dataFim']) ? \Carbon\Carbon::parse($filtros['dataFim'])->format('d/m/Y') : 'Todos' }}
    &nbsp;|&nbsp;
    Documento: gerado em {{ now()->format('d/m/Y \à\s H:i') }} por {{ session('usuario_logado.nome', 'Sistema') }}    
</div>

</body>
</html>

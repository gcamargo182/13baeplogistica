<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Recibo Nº {{ str_pad($movimentacao->idMovimentacao, 3, '0', STR_PAD_LEFT) }}/40/{{ date('y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: "Times New Roman", serif;
            font-size: 11px;
            color: #000;
            padding: 30px 40px;
        }

        /* ── Cabeçalho ── */
        .header {
            text-align: center;
            margin-bottom: 18px;
        }
        .header img {
            src: url("{{ public_path('images/logo_pm.png') }}");
            width: 320px;
            margin-bottom: 8px;
        }
        .header .unidade {
            font-family: "Times New Roman", serif;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Número do recibo ── */
        .recibo-num {
            font-family: "Times New Roman", serif;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 14px 0 10px;
        }

        /* ── Texto introdutório ── */
        .intro {
            font-family: "Times New Roman", serif;
            text-align: center;
            margin-bottom: 12px;
            font-size: 18px;
        }

        /* ── Tabela de materiais ── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table th {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            background: #fff;
        }
        table td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
            font-size: 16px;
            height: 22px;
        }

        /* ── Observação ── */
        .obs-wrapper {
            font-family: "Times New Roman", serif;
            border: 1px solid #000;
            margin-bottom: 28px;
        }
        .obs-title {
            font-family: "Times New Roman", serif;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            padding: 4px;
            border-bottom: 1px solid #000;
        }
        .obs-body {
            font-family: "Times New Roman", serif;
            padding: 8px;
            font-size: 16px;
            min-height: 60px;
        }

        /* ── Assinaturas ── */
        .assinaturas {
            width: 100%;
            display: table;
        }
        .assinatura-col {
            display: table-cell;
            width: 48%;
            border: 1px solid #000;
            padding: 6px 10px;
            vertical-align: top;
        }
        .assinatura-col .titulo {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 28px;
        }
        .assinatura-col .campo {
            font-size: 16px;
            border-bottom: 1px solid #000;
            margin-bottom: 4px;
            padding-bottom: 2px;
        }
        .assinatura-col .campo span {
            font-size: 16px;
            color: #444;
        }
        .assinatura-spacer {
            display: table-cell;
            width: 4%;
        }

        /* ── Data e rodapé ── */
        .data {
            margin-top: 18px;
            font-size: 16px;
            font-family: "Times New Roman", serif;
        }
        .rodape {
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

{{-- ── CABEÇALHO INSTITUCIONAL ── --}}
<div class="header">
    @php
        $logoPath   = public_path('images/logo_pm.png');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;
    @endphp
    @if($logoBase64)
        <img src="{{ $logoBase64 }}" alt="Logo PM SP">
    @endif
    <div class="unidade">Décimo Terceiro Batalhão de Ações Especiais de Polícia</div>
</div>

{{-- ── NÚMERO DO RECIBO ── --}}
<div class="recibo-num">
    RECIBO Nº {{ str_pad($movimentacao->idMovimentacao, 3, '0', STR_PAD_LEFT) }}/40/{{ date('y') }}
</div>

{{-- ── TEXTO INTRODUTÓRIO ── --}}
<div class="intro">
    @if($movimentacao->tipoMovimentacao === 'SAIDA')
        Recebi do P/4 do 13ºBAEP o(s) material(is) abaixo descrito(s):
    @else
        Recebi em devolução ao P/4 do 13ºBAEP o(s) material(is) abaixo descrito(s):
    @endif
</div>

{{-- ── TABELA DE MATERIAIS ── --}}
<table>
    <thead>
        <tr>
            <th style="width:50%;">Material</th>
            <th style="width:30%;">Categoria</th>
            <th style="width:20%;">Quantidade</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $movimentacao->material->nomeMaterial ?? '—' }}</td>
            <td>{{ $movimentacao->material->categoria->nomeCategoria ?? '—' }}</td>
            <td>{{ $movimentacao->quantidadeMovimentacao }}</td>
        </tr>
        {{-- linhas em branco para parecer o modelo institucional --}}
        @for($i = 0; $i < 5; $i++)
        <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
        @endfor
    </tbody>
</table>

{{-- ── OBSERVAÇÃO ── --}}
<div class="obs-wrapper">
    <div class="obs-title">Observação</div>
    <div class="obs-body">
        {{ $movimentacao->observacaoMovimentacao ?? '' }}
    </div>
</div>

{{-- ── ASSINATURAS ── --}}
<div class="assinaturas">
    <div class="assinatura-col">
        <div class="titulo">
            ENTREGUE POR:
            <span style="font-size:14px;font-weight:normal;font-style:italic;color:#000000;">
                Assinado Digitalmente em {{ \Carbon\Carbon::parse($movimentacao->dataMovimentacao)->format('d/m/Y \à\s H:i') }}
            </span>
        </div>
        <div class="campo">Nome: <strong>{{ $movimentacao->usuario->nomeUsuario ?? '' }}</strong></div>
        <div class="campo">RE: <span>{{ $movimentacao->usuario->reUsuario ?? '' }}</span></div>
        <div class="campo">Posto/Graduação: <span>{{ $movimentacao->usuario->postograduacaoUsuario ?? '' }}</span></div>
        <div class="campo">Unidade: <span>{{ $movimentacao->usuario->unidadeUsuario ?? '' }}</span></div>
    </div>
    <div class="assinatura-spacer"></div>
    <div class="assinatura-col">
        <div class="titulo">
            RECEBIDO POR:
            <span style="font-size:14px;font-weight:normal;font-style:italic;color:#000000;">
                Assinado Digitalmente em {{ \Carbon\Carbon::parse($movimentacao->dataMovimentacao)->format('d/m/Y \à\s H:i') }}
            </span>
        </div>
        <div class="campo">Nome: <strong>{{ $movimentacao->usuarioRetirada->nomeUsuario ?? '' }}</strong></div>
        <div class="campo">RE: <span>{{ $movimentacao->usuarioRetirada->reUsuario ?? '' }}</span></div>
        <div class="campo">Posto/Graduação: <span>{{ $movimentacao->usuarioRetirada->postograduacaoUsuario ?? '' }}</span></div>
        <div class="campo">Unidade: <span>{{ $movimentacao->usuarioRetirada->unidadeUsuario ?? '' }}</span></div>
    </div>
</div>

<div class="rodape">    
    Documento: movimentado em {{ \Carbon\Carbon::parse($movimentacao->dataMovimentacao)->format('d/m/Y H:i') }}
    por {{ $movimentacao->usuario->nomeUsuario ?? 'Sistema' }}
    &nbsp;|&nbsp;
    Gerado em {{ now()->format('d/m/Y H:i') }}
</body>
</html>

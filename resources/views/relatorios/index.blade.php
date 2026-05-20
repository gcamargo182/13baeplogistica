@extends('template.layout')
@section('conteudo')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-dark mb-0">
        <i class="fas fa-file-alt me-2"></i>Relatórios de Movimentação
    </h2>
</div>

{{-- Formulário de filtros + botões de exportação --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">
        <i class="fas fa-filter me-2 text-white"></i>Filtros
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('relatorios.index') }}" id="formFiltro">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Data Início</label>
                    <input type="date" name="dataInicio" class="form-control" value="{{ request('dataInicio') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Data Fim</label>
                    <input type="date" name="dataFim" class="form-control" value="{{ request('dataFim') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Tipo</label>
                    <select name="tipoMovimentacao" class="form-select">
                        <option value="">Todos</option>
                        <option value="ENTRADA" {{ request('tipoMovimentacao') == 'ENTRADA' ? 'selected' : '' }}>Entrada</option>
                        <option value="SAIDA"   {{ request('tipoMovimentacao') == 'SAIDA'   ? 'selected' : '' }}>Saída</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Todos</option>
                        <option value="CONCLUIDA" {{ request('status') == 'CONCLUIDA' ? 'selected' : '' }}>Concluída</option>
                        <option value="PENDENTE"  {{ request('status') == 'PENDENTE'  ? 'selected' : '' }}>Pendente</option>
                        <option value="CANCELADA" {{ request('status') == 'CANCELADA' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted">Busca (material ou observação)</label>
                    <input type="text" name="busca" class="form-control" placeholder="Digite para buscar..." value="{{ request('busca') }}">
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Filtrar
                    </button>
                    <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Limpar
                    </a>
                    {{-- Exportar PDF --}}
                    <a id="btnExportPdf" href="{{ route('relatorios.pdf', request()->all()) }}" class="btn btn-danger ms-auto">
                        <i class="fas fa-file-pdf me-1"></i>Exportar PDF
                    </a>
                    {{-- Exportar Excel --}}
                    <a id="btnExportExcel" href="{{ route('relatorios.excel', request()->all()) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i>Exportar Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Cards de resumo do período --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-4 fw-bold text-primary">{{ $totalMovimentacoes }}</div>
            <div class="small text-muted">Total</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-4 fw-bold text-success">{{ $totalEntradas }}</div>
            <div class="small text-muted">Entradas</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-4 fw-bold text-primary">{{ $totalSaidas }}</div>
            <div class="small text-muted">Saídas</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-4 fw-bold text-success">{{ $totalConcluidas }}</div>
            <div class="small text-muted">Concluídas</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm text-center py-3">
            <div class="fs-4 fw-bold text-warning">{{ $totalPendentes }}</div>
            <div class="small text-muted">Pendentes</div>
        </div>
    </div>
</div>

{{-- Tabela de resultados --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list me-2 text-white"></i>Resultados
        </h5>
        <span class="badge bg-secondary">{{ $totalMovimentacoes }} registro(s)</span>
    </div>
    <div class="card-body p-0">
        @if($movimentacoes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Tipo</th>
                        <th>Material</th>
                        <th>Qtd</th>
                        <th>Operador</th>
                        <th>Usuário</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Observação</th>
                        <th>Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movimentacoes as $mov)
                    <tr>
                        <td class="text-muted small">{{ $mov->idMovimentacao }}</td>
                        <td>
                            @if($mov->tipoMovimentacao === 'ENTRADA')
                                <span class="badge bg-success"><i class="fas me-0"></i>Entrada</span>
                            @else
                                <span class="badge bg-primary"><i class="fas me-0"></i>Saída</span>
                            @endif
                        </td>
                        <td>{{ $mov->material->nomeMaterial ?? '—' }}</td>
                        <td>{{ $mov->quantidadeMovimentacao }}</td>
                        <td>{{ $mov->usuario->nomeUsuario ?? '—' }}</td>
                        <td>{{ $mov->usuarioRetirada->nomeUsuario ?? '—' }}</td>
                        <td>
                            @if($mov->statusMovimentacao === 'PENDENTE')
                                <span class="badge bg-warning text-dark">Pendente</span>
                            @elseif($mov->statusMovimentacao === 'CONCLUIDA')
                                <span class="badge bg-success">Concluída</span>
                            @else
                                <span class="badge bg-secondary">Cancelada</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ \Carbon\Carbon::parse($mov->dataMovimentacao)->format('d/m/Y H:i') }}</td>
                        <td class="small text-muted">{{ $mov->observacaoMovimentacao ?? '—' }}</td>
                        <td>
                            @if($mov->statusMovimentacao === 'CONCLUIDA')
                                <a href="{{ route('movimentacao.recibo', $mov->idMovimentacao) }}" class="btn btn-sm btn-outline-danger" title="Baixar Recibo">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                Nenhuma movimentação encontrada com os filtros aplicados.
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function atualizarLinksExportacao() {
        const form = document.getElementById('formFiltro');
        const params = new URLSearchParams();

        ['dataInicio','dataFim','tipoMovimentacao','status','busca'].forEach(function(campo) {
            const el = form.querySelector('[name="' + campo + '"]');
            if (el && el.value) params.set(campo, el.value);
        });

        const query = params.toString() ? '?' + params.toString() : '';
        document.getElementById('btnExportPdf').href   = '{{ route('relatorios.pdf') }}' + query;
        document.getElementById('btnExportExcel').href = '{{ route('relatorios.excel') }}' + query;
    }

    document.getElementById('formFiltro')
        .querySelectorAll('input, select')
        .forEach(el => el.addEventListener('change', atualizarLinksExportacao));

    document.getElementById('formFiltro')
        .querySelectorAll('input[type="text"]')
        .forEach(el => el.addEventListener('input', atualizarLinksExportacao));

    // Executa ao carregar para sincronizar com filtros já aplicados via URL
    atualizarLinksExportacao();
</script>
@endpush

@endsection
@extends('template.layout')

@section('conteudo')

{{-- Cards de resumo --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #0d6efd !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:48px;height:48px;background:#e7f0ff;">
                    <i class="fas fa-boxes fa-lg text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Materiais Ativos</div>
                    <div class="fw-bold fs-4">{{ $totalMateriais }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #dc3545 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:48px;height:48px;background:#fdecea;">
                    <i class="fas fa-exclamation-triangle fa-lg text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Estoque Crítico</div>
                    <div class="fw-bold fs-4">{{ $estoqueCritico }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ffc107 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:48px;height:48px;background:#fff8e1;">
                    <i class="fas fa-clock fa-lg text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Movim. Pendentes</div>
                    <div class="fw-bold fs-4">{{ $movimentacoesPendentes }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #198754 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:48px;height:48px;background:#e6f4ea;">
                    <i class="fas fa-users fa-lg text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Usuários Ativos</div>
                    <div class="fw-bold fs-4">{{ $totalUsuarios }}</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Alertas de estoque crítico/baixo --}}
@if($materiaisCriticos->count() > 0)
<div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
    <i class="fas fa-exclamation-circle mt-1"></i>
    <div>
        <strong>Atenção: materiais com estoque baixo ou crítico!</strong>
        <ul class="mb-0 mt-1">
            @foreach($materiaisCriticos as $m)
                <li>
                    <a href="{{ route('materiais.buscar', $m->idMaterial) }}" class="alert-link">
                        {{ $m->nomeMaterial }}
                    </a>
                    —
                    @if($m->quantidadeMaterial == 0)
                        <span class="badge bg-danger">SEM ESTOQUE</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $m->quantidadeMaterial }} unidade(s)</span>
                    @endif
                    @if($m->categoria)
                        <span class="text-muted small">({{ $m->categoria->nomeCategoria }})</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="row g-3">

    {{-- COLUNA ESQUERDA: tabelas empilhadas --}}
    <div class="col-12 col-lg-8 d-flex flex-column gap-3">

    {{-- Últimas movimentações --}}
    <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-exchange-alt me-2 text-white"></i>Últimas Movimentações</span>
                <a href="{{ route('movimentacao.index') }}" class="btn btn-sm btn-outline-light btn-dark-hover">Ver todas</a>
            </div>
            <div class="card-body p-0">
                @if($ultimasMovimentacoes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Material</th>
                                <th>Tipo</th>
                                <th>Qtd</th>
                                <th>Usuário</th>
                                <th>Status</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimasMovimentacoes as $mov)
                            <tr>
                                <td class="text-muted small">{{ $mov->idMovimentacao }}</td>
                                <td>{{ $mov->material->nomeMaterial ?? '—' }}</td>
                                <td>
                                    @if($mov->tipoMovimentacao === 'ENTRADA')
                                        <span class="badge bg-success"><i class="fas me-0"></i>Entrada</span>
                                    @else
                                        <span class="badge bg-primary"><i class="fas me-0"></i>Saída</span>
                                    @endif
                                </td>
                                <td>{{ $mov->quantidadeMovimentacao }}</td>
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
                                <td class="small text-muted">
                                    {{ \Carbon\Carbon::parse($mov->dataMovimentacao)->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Nenhuma movimentação registrada.
                    </div>
                @endif
            </div>
        </div>

    </div>{{-- fim col-lg-8 --}}

    {{-- COLUNA DIREITA: resumo do dia + ações rápidas --}}
    <div class="col-12 col-lg-4 d-flex flex-column gap-3">

        {{-- Resumo do dia --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <i class="fas fa-calendar-day me-2 text-white"></i>Hoje
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Movimentações</span>
                    <span class="fw-bold">{{ $movimentacoesHoje }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Entradas</span>
                    <span class="fw-bold text-success">{{ $entradasHoje }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Saídas</span>
                    <span class="fw-bold text-primary">{{ $saidasHoje }}</span>
                </div>
            </div>
        </div>

        {{-- Ações rápidas --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <i class="fas fa-bolt me-2 text-warning"></i>Ações Rápidas
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('movimentacao.cadastrar') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nova Movimentação
                </a>
                <a href="{{ route('materiais.cadastrar') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-box me-2"></i>Cadastrar Material
                </a>
                <a href="{{ route('categorias.cadastrar') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-tag me-2"></i>Nova Categoria
                </a>
                <a href="{{ route('movimentacao.index') }}?status=PENDENTE" class="btn btn-outline-warning text-dark">
                    <i class="fas fa-signature me-2"></i>Assinar Pendentes
                    @if($movimentacoesPendentes > 0)
                        <span class="badge bg-danger ms-1">{{ $movimentacoesPendentes }}</span>
                    @endif
                </a>
            </div>
        </div>

    </div>
</div>

{{-- Gráfico de movimentações --}}
<div class="card border-0 shadow-sm mt-3">
    <div class="card-header bg-dark text-white">
        <i class="fas fa-chart-bar me-2 text-white"></i>Movimentações — Últimos 6 Meses
    </div>
    <div class="card-body">
        <canvas id="graficoMovimentacoes" height="90"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('graficoMovimentacoes').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($graficoMeses),
            datasets: [
                {
                    label: 'Entradas',
                    data: @json($graficoEntradas),
                    backgroundColor: 'rgba(25, 135, 84, 0.7)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                },
                {
                    label: 'Saídas',
                    data: @json($graficoSaidas),
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endpush

@endsection

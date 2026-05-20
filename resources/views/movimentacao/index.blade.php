@extends('template.layout')
@section('conteudo')

    <div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark">
                <i class="fa fa-exchange me-2"></i>
                Gestão de Movimentação
            </h2>
            @if(session('usuario_logado.perfil') === 'USER')
                <a href="#" class="btn btn-primary" onclick="alert('Você não tem permissão!')">
                    <i class="fas fa-plus me-2"></i>
                    Nova Movimentação
                </a>
            @elseif(session('usuario_logado.perfil') === 'ADMIN')
                <a href="{{ route('movimentacao.cadastrar') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Nova Movimentação
                </a>
            @endif
        </div>

        <!-- Card de Estatísticas -->
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total de Movimentações</h6>
                                <h2>{{ $totalMovimentacoes ?? 0 }}</h2>
                                <small>Movimentações cadastradas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fa fa-exchange fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Tipo de Movimentação</h6>
                                <h2>{{ $movimentacaoEntrada ?? 0 }}</h2>
                                <small>Entrada</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-arrow-down fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Tipo de Movimentação</h6>
                                <h2>{{ $movimentacaoSaida ?? 0 }}</h2>
                                <small>Saída</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-arrow-up fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>          
            
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Movimentações Pendentes</h6>
                                <h2>{{ $movimentacoesPendentes ?? 0 }}</h2>
                                <small>Pendente Assinatura</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card w-100" style="max-width: 100vw;">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2 text-white"></i>Filtros
                </h5>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <form method="GET" action="{{ route('movimentacao.index') }}">
                    <!-- Linha dos Filtros -->
                    <div class="row mb-3">                        
                        <div class="col-md-3">
                            <input type="date" name="dataInicio" class="form-control" value="{{ request('dataInicio') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="dataFim" class="form-control" value="{{ request('dataFim') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="tipoMovimentacao" class="form-select">
                                <option value="">Todos os Tipos</option>
                                <option value="ENTRADA" {{ request('tipoMovimentacao') == 'ENTRADA' ? 'selected' : '' }}>Entrada</option>
                                <option value="SAIDA" {{ request('tipoMovimentacao') == 'SAIDA' ? 'selected' : '' }}>Saída</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Todos os Status</option>
                                <option value="CONCLUIDA" {{ request('status') == 'CONCLUIDA' ? 'selected' : '' }}>Concluída</option>
                                <option value="PENDENTE" {{ request('status') == 'PENDENTE' ? 'selected' : '' }}>Pendente</option>
                                <option value="CANCELADA" {{ request('status') == 'CANCELADA' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select name="operador" class="form-select">
                                <option value="">Todos os Operadores</option>
                                @foreach(($usuarios ?? collect())->where('perfilUsuario', 'ADMIN') as $usuario)
                                <option value="{{ $usuario->idUsuario }}" {{ request('operador') == $usuario->idUsuario ? 'selected' : '' }}>
                                    {{ $usuario->nomeUsuario }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="usuario" class="form-select">
                                <option value="">Todos os Usuários</option>
                                @foreach(($usuarios ?? collect())->where('perfilUsuario', 'USER') as $usuario)
                                <option value="{{ $usuario->idUsuario }}" {{ request('usuario') == $usuario->idUsuario ? 'selected' : '' }}>
                                {{ $usuario->nomeUsuario }}
                                </option>
                                @endforeach
                            </select>
                        </div>                        
                        <div class="col-md-4">
                            <input type="text" name="busca" class="form-control" placeholder="Produto, observação..." value="{{ request('busca') }}">
                        </div>
                    </div>
                    
                    <!-- Linha dos Botões -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Filtrar
                                </button>
                                <a href="{{ route('movimentacao.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Limpar Filtros
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Mensagem de filtros ativos -->
                @if(request()->hasAny(['status', 'categoria', 'estoque', 'busca']))
                                            
                    <div class="alert alert-secondary">
                        <i class="fas fa-filter me-2"></i>
                        <strong>Filtros ativos:</strong>

                        @if(request('dataInicio'))
                            Início:
                            <span class="badge bg-primary">
                                {{ \Carbon\Carbon::parse(request('dataInicio'))->format('d/m/Y') }}
                            </span>
                        @endif
                        @if(request('dataFim'))
                            Fim:
                            <span class="badge bg-primary">
                                {{ \Carbon\Carbon::parse(request('dataFim'))->format('d/m/Y') }}
                            </span>
                        @endif
                        
                        @if(request('tipoMovimentacao'))
                            Tipo: 
                            <span class="badge 
                                {{ request('tipoMovimentacao') == 'ENTRADA' ? 'bg-primary' :
                                (request('tipoMovimentacao') == 'SAIDA' ? 'bg-warning' : 'bg-secondary' ) }}">
                                {{ request('tipoMovimentacao') }}</span>
                        @endif

                        @if(request('status'))
                            Estoque:
                            <span class="badge 
                                {{ request('status') == 'PENDENTE' ? 'bg-warning' : 
                                (request('status') == 'CONCLUIDA' ? 'bg-success' : 
                                (request('status') == 'CANCELADA' ? 'bg-danger' : 'bg-secondary')) }}">
                                {{ request('status') == 'PENDENTE' ? 'PENDENTE' : 
                                (request('status') == 'CONCLUIDA' ? 'CONCLUIDA' : 
                                (request('status') == 'CANCELADA' ? 'CANCELADA' : request('status'))) }}
                            </span>
                        @endif

                        @if(request('operador'))
                            Operador:
                            @php
                                $operador = ($usuarios ?? collect())->where('idUsuario', request('operador'))->first();
                            @endphp
                            <span class="badge bg-primary">
                                {{ $operador->nomeUsuario ?? 'Operador não encontrado' }}
                            </span>
                        @endif

                        @if(request('usuario'))
                            Usuário:
                            @php
                                $usuario = ($usuarios ?? collect())->where('idUsuario', request('usuario'))->first();
                            @endphp
                            <span class="badge bg-primary">
                                {{ $usuario->nomeUsuario ?? 'Usuário não encontrado' }}
                            </span>
                        @endif
                        
                        @if(request('busca'))
                            Busca:
                            <span class="badge bg-primary">
                                "{{ request('busca') }}"
                            </span>
                        @endif                        
                    </div>
                @endif

                <!-- Tabela -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Material</th>
                                <th>Quantidade</th>
                                <th>Movimentado por</th>
                                <th>Retirado por</th>
                                <th>Data da Movimentação</th>
                                <th>Status</th>
                                <th>Observação</th>
                                <th colspan="3" style="text-align: center;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movimentacoes ?? [] as $movimentacao)
                            <tr>
                                <td>{{ $movimentacao->idMovimentacao }}</td>
                                <td>{{ $movimentacao->tipoMovimentacao }}</td>
                                <td>{{ $movimentacao->material->nomeMaterial ?? 'Material não encontrado' }}</td>
                                <td>{{ $movimentacao->quantidadeMovimentacao }}</td>
                                <td>{{ $movimentacao->usuario->nomeUsuario ?? 'Usuário não encontrado' }}</td>
                                <td>{{ $movimentacao->usuarioRetirada->nomeUsuario ?? 'Usuário não encontrado' }}</td>
                                <td>{{ \Carbon\Carbon::parse($movimentacao->dataMovimentacao)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ $movimentacao->statusMovimentacao == 'PENDENTE' ? 'bg-warning' : ($movimentacao->statusMovimentacao == 'CANCELADA' ? 'bg-danger' : ($movimentacao->statusMovimentacao == 'CONCLUIDA' ? 'bg-success' : 'bg-secondary')) }}">{{ $movimentacao->statusMovimentacao }}
                                    </span>
                                </td>
                                <td>{{ $movimentacao->observacaoMovimentacao }}</td>
                                <td colspan="3" style="text-align: center;">
                                    @if(session('usuario_logado.perfil') === 'USER')
                                        <a href="#" class="btn btn-primary btn-sm" title="Assinar" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-signature"></i>
                                        </a>
                                        <a href="#" class="btn btn-warning btn-sm" title="Alterar" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm" title="Excluir" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @elseif(session('usuario_logado.perfil') === 'ADMIN')
                                        <button type="button"
                                            class="btn btn-primary btn-sm btn-assinar"
                                            title="Assinar"
                                            data-url="{{ route('movimentacao.assinar.post', $movimentacao->idMovimentacao) }}"
                                            data-status="{{ $movimentacao->statusMovimentacao }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAssinar">
                                            <i class="fas fa-signature"></i>
                                        </button>
                                        <a href="{{ route('movimentacao.buscar', $movimentacao->idMovimentacao) }}" class="btn btn-warning btn-sm" title="Alterar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('movimentacao.destroy', $movimentacao->idMovimentacao) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir esta movimentação?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <span class="text-muted fs-5">Nenhum material cadastrado ainda.</span><br>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Assinatura -->
<div class="modal fade" id="modalAssinar" tabindex="-1" aria-labelledby="modalAssinarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header" style="background-color: #000; color: #E8CF12;">
                <h5 class="modal-title" id="modalAssinarLabel">
                    <i class="fas fa-signature me-2"></i>Assinar Movimentação
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formAssinar" action="">
                @csrf
                <div class="modal-body">
                    <div id="msgMovimentacaoConcluida" class="alert alert-danger d-none">
                        <i class="fas fa-exclamation-circle me-2"></i>Esta movimentação já foi assinada e concluída.
                    </div>
                    <div id="camposAssinatura">
                        <p class="text-muted small mb-3">
                            <i class="fas fa-lock me-1"></i>Informe as senhas para confirmar e concluir a movimentação.
                        </p>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Senha do Usuário (Retirada)</label>
                            <input type="password" name="senhaCliente" id="senhaCliente" class="form-control" autocomplete="off">
                            <div class="invalid-feedback" id="erroSenhaCliente"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Senha do Administrador</label>
                            <input type="password" name="senhaOperador" id="senhaOperador" class="form-control" autocomplete="off">
                            <div class="invalid-feedback" id="erroSenhaOperador"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </button>
                    <button type="submit" id="btnConcluirAssinar" class="btn btn-success">
                        <i class="fas fa-check me-1"></i>Concluir Movimentação
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Configura o modal ao clicar em assinar
    document.querySelectorAll('.btn-assinar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = this.dataset.url;
            var status = this.dataset.status;

            document.getElementById('formAssinar').action = url;
            document.getElementById('senhaCliente').value = '';
            document.getElementById('senhaOperador').value = '';
            document.getElementById('senhaCliente').classList.remove('is-invalid');
            document.getElementById('senhaOperador').classList.remove('is-invalid');
            document.getElementById('erroSenhaCliente').textContent = '';
            document.getElementById('erroSenhaOperador').textContent = '';

            if (status === 'CONCLUIDA') {
                document.getElementById('camposAssinatura').classList.add('d-none');
                document.getElementById('btnConcluirAssinar').classList.add('d-none');
                document.getElementById('msgMovimentacaoConcluida').classList.remove('d-none');
            } else {
                document.getElementById('camposAssinatura').classList.remove('d-none');
                document.getElementById('btnConcluirAssinar').classList.remove('d-none');
                document.getElementById('msgMovimentacaoConcluida').classList.add('d-none');
            }
        });
    });

    // Reabre o modal automaticamente se houver erros de assinatura
    @if($errors->any() && session('assinar_modal_id'))
        var form = document.getElementById('formAssinar');
        form.action = '{{ route("movimentacao.assinar.post", session("assinar_modal_id")) }}';

        @if($errors->has('senhaCliente'))
            document.getElementById('senhaCliente').classList.add('is-invalid');
            document.getElementById('erroSenhaCliente').textContent = '{{ $errors->first("senhaCliente") }}';
        @endif
        @if($errors->has('senhaOperador'))
            document.getElementById('senhaOperador').classList.add('is-invalid');
            document.getElementById('erroSenhaOperador').textContent = '{{ $errors->first("senhaOperador") }}';
        @endif

        new bootstrap.Modal(document.getElementById('modalAssinar')).show();
    @endif
});
</script>
@endpush

@endsection
@extends('template.layout')

@section('conteudo')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-dark mb-0">
        <i class="fas fa-cogs me-2"></i>Painel Administrativo
    </h2>
</div>

{{-- ── CARDS ─────────────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #0d6efd !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#e7f0ff;">
                    <i class="fas fa-users fa-lg text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total de Usuários</div>
                    <div class="fw-bold fs-4">{{ $totalUsuarios }}</div>
                    <div class="small text-muted">
                        <span class="text-success">{{ $usuariosAtivos }} ativos</span> /
                        <span class="text-danger">{{ $usuariosInativos }} inativos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #6f42c1 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#f0ebff;">
                    <i class="fas fa-user-shield fa-lg" style="color:#6f42c1;"></i>
                </div>
                <div>
                    <div class="text-muted small">Perfis Ativos</div>
                    <div class="fw-bold fs-4">{{ $totalAdmins + $totalUsers }}</div>
                    <div class="small text-muted">
                        <span style="color:#6f42c1;">{{ $totalAdmins }} admin</span> /
                        <span class="text-secondary">{{ $totalUsers }} usuário</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #198754 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#e6f4ea;">
                    <i class="fas fa-tags fa-lg text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Categorias Ativas</div>
                    <div class="fw-bold fs-4">{{ $categoriasAtivas }}</div>
                    @if($categoriasInativas->count() > 0)
                        <div class="small text-danger">{{ $categoriasInativas->count() }} inativa(s)</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #FF0000 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#ffe5e5;">
                    <i class="fas fa-exclamation-triangle fa-lg text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Estoque Crítico</div>
                    <div class="fw-bold fs-4 {{ $estoqueCritico > 0 ? 'text-danger' : '' }}">{{ $estoqueCritico }}</div>
                    <div class="small text-muted">
                        {{ $estoqueCritico > 0 ? 'abaixo do mínimo' : 'tudo em ordem' }}
                        @if($semEstoqueMinimo > 0)
                            · <span class="text-warning">{{ $semEstoqueMinimo }} sem limite</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── TABS ─────────────────────────────────────────────────────────────── --}}
<ul class="nav nav-tabs mb-0" id="painelTabs">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-usuarios">
            <i class="fas fa-users me-1"></i>Gestão de Usuários
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-configuracoes">
            <i class="fas fa-sliders-h me-1"></i>Configurações
        </button>
    </li>
</ul>

<div class="tab-content border border-top-0 rounded-bottom bg-white p-4 shadow-sm">

    {{-- ── TAB 1: Gestão de Usuários ─────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm bg-dark text-white tab-pane fade show active" id="tab-usuarios">

        <div class="d-flex justify-content-between align-items-center mx-2 mb-2">
            <h5 class="mb-0 mt-2"><i class="fas fa-users me-2 text-white"></i>Usuários Cadastrados</h5>
            <a href="{{ route('usuarios.register') }}" class="mt-2 btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Novo Usuário
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Posto</th>
                        <th>Unidade</th>
                        <th>Perfil</th>
                        <th>Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $u)
                    <tr class="{{ $u->statusUsuario === 'INATIVO' ? 'table-secondary text-muted' : '' }}">
                        <td class="small text-muted">{{ $u->idUsuario }}</td>
                        <td>
                            <span class="fw-semibold">{{ $u->nomeUsuario }}</span>
                            <div class="small text-muted">{{ $u->emailUsuario }}</div>
                        </td>
                        <td class="small">{{ $u->cpfUsuario }}</td>
                        <td class="small">{{ $u->postograduacaoUsuario }}</td>
                        <td class="small">{{ $u->unidadeUsuario }}</td>
                        <td>
                            {{-- Alterar perfil --}}
                            @if($u->idUsuario !== session('usuario_logado.id'))
                            <form action="{{ route('painel.alterarPerfil', $u->idUsuario) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <select name="perfil" class="form-select form-select-sm d-inline-block w-auto"
                                        onchange="this.form.submit()"
                                        style="min-width:90px;">
                                    <option value="ADMIN" {{ $u->perfilUsuario === 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                                    <option value="USER"  {{ $u->perfilUsuario === 'USER'  ? 'selected' : '' }}>USER</option>
                                </select>
                            </form>
                            @else
                                <span class="badge bg-primary">{{ $u->perfilUsuario }}</span>
                            @endif
                        </td>
                        <td>
                            @if($u->statusUsuario === 'ATIVO')
                                <span class="badge bg-success">Ativo</span>
                            @else
                                <span class="badge bg-danger">Inativo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">

                                {{-- Ativar / Inativar --}}
                                @if($u->idUsuario !== session('usuario_logado.id'))
                                <form action="{{ route('painel.toggleStatus', $u->idUsuario) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $u->statusUsuario === 'ATIVO' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                            title="{{ $u->statusUsuario === 'ATIVO' ? 'Inativar' : 'Ativar' }}"
                                            onclick="return confirm('{{ $u->statusUsuario === 'ATIVO' ? 'Inativar' : 'Ativar' }} o usuário {{ $u->nomeUsuario }}?')">
                                        <i class="fas {{ $u->statusUsuario === 'ATIVO' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    </button>
                                </form>
                                @endif

                                {{-- Redefinir senha --}}
                                <button class="btn btn-sm btn-outline-warning"
                                        title="Redefinir Senha"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSenha{{ $u->idUsuario }}">
                                    <i class="fas fa-key"></i>
                                </button>

                            </div>
                        </td>
                    </tr>

                    {{-- Modal redefinir senha --}}
                    <div class="modal fade" id="modalSenha{{ $u->idUsuario }}" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h6 class="modal-title"><i class="fas fa-key me-2"></i>Redefinir Senha</h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('painel.redefinirSenha', $u->idUsuario) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <div class="modal-body">
                                        <p class="small text-muted mb-2">Usuário: <strong>{{ $u->nomeUsuario }}</strong></p>
                                        <label class="form-label small">Nova Senha</label>
                                        <input type="password" name="novaSenha" class="form-control form-control-sm"
                                               placeholder="Mínimo 6 caracteres" required minlength="6">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-sm btn-warning">Redefinir</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                            Nenhum usuário cadastrado.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── TAB 2: Configurações ───────────────────────────────────────────── --}}
    <div class="tab-pane fade" id="tab-configuracoes">

        <div class="row g-4">

            {{-- Categorias Inativas --}}
            <div class="col-12 col-lg-5">
                <h5 class="mb-3"><i class="fas fa-tags me-2 text-warning"></i>Categorias Inativas</h5>

                @if($categoriasInativas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Categoria</th>
                                <th>Descrição</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categoriasInativas as $cat)
                            <tr>
                                <td class="fw-semibold">{{ $cat->nomeCategoria }}</td>
                                <td class="small text-muted">{{ $cat->descricaoCategoria ?? '—' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('painel.reativarCategoria', $cat->idCategoria) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success"
                                                title="Reativar"
                                                onclick="return confirm('Reativar a categoria {{ $cat->nomeCategoria }}?')">
                                            <i class="fas fa-redo me-1"></i>Reativar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center text-muted py-4 border rounded">
                        <i class="fas fa-check-circle fa-2x text-warning mb-2 d-block"></i>
                        Todas as categorias estão ativas.
                    </div>
                @endif
            </div>

            {{-- Estoque Mínimo --}}
            <div class="col-12 col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><i class="fas fa-sliders-h me-2 text-primary"></i>Estoque Mínimo por Material</h5>
                    <button type="submit" form="formEstoqueLote" class="btn btn-warning btn-sm">
                        <i class="fas fa-save me-1"></i>Salvar Todos
                    </button>
                </div>
                <p class="small text-muted mb-3">
                    Defina a quantidade mínima de cada material. O sistema alerta quando o estoque cair abaixo desse valor.
                </p>

                <form id="formEstoqueLote" action="{{ route('painel.estoqueMinimo.lote') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Material</th>
                                    <th>Categoria</th>
                                    <th class="text-center">Qtd Atual</th>
                                    <th style="width:140px;">Estoque Mínimo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($materiais as $mat)
                                <tr class="{{ $mat->quantidadeMaterial == 0 ? 'table-danger' : ($mat->quantidadeMaterial <= $mat->estoqueMinimo && $mat->estoqueMinimo > 0 ? 'table-warning' : '') }}">
                                    <td class="fw-semibold">{{ $mat->nomeMaterial }}</td>
                                    <td class="small text-muted">{{ $mat->categoria->nomeCategoria ?? '—' }}</td>
                                    <td class="text-center">
                                        @if($mat->quantidadeMaterial == 0)
                                            <span class="badge bg-danger">0</span>
                                        @elseif($mat->estoqueMinimo > 0 && $mat->quantidadeMaterial <= $mat->estoqueMinimo)
                                            <span class="badge bg-warning text-dark">{{ $mat->quantidadeMaterial }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $mat->quantidadeMaterial }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="number" name="estoques[{{ $mat->idMaterial }}]"
                                               value="{{ $mat->estoqueMinimo }}"
                                               min="0" class="form-control form-control-sm"
                                               style="width:90px;">
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Nenhum material ativo.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                @if($materiais->count() > 5)
                <div class="text-end mt-2">
                    <button type="submit" form="formEstoqueLote" class="btn btn-warning btn-sm">
                        <i class="fas fa-save me-1"></i>Salvar Todos
                    </button>
                </div>
                @endif
            </div>

        </div>
    </div>

</div>

@endsection

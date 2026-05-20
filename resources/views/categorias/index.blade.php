@extends('template.layout')
@section('conteudo')
    
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark">
                <i class="fas fa-tags me-2"></i>
                Gestão de Categorias
            </h2>
            @if(session('usuario_logado.perfil') === 'USER')
                <a href="#" class="btn btn-primary" onclick="alert('Você não tem permissão!')">
                    <i class="fas fa-plus me-2"></i>
                    Nova Categoria
                </a>
            @elseif(session('usuario_logado.perfil') === 'ADMIN')
            <a href="{{ route('categorias.cadastrar') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Nova Categoria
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
                                <h6 class="card-title">Total de Categorias</h6>
                                <h2>{{ $totalCategorias }}</h2>
                                <small>Categorias cadastradas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tags fa-2x"></i>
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
                                <h6 class="card-title">Categorias Ativas</h6>
                                <h2>{{ $categoriasAtivas }}</h2>
                                <small>Em operação</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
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
                                <h6 class="card-title">Categorias Inativas</h6>
                                <h2>{{ $categoriasInativas }}</h2>
                                <small>Sem operação</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-xmark-circle fa-2x"></i>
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
                                <h6 class="card-title">Categoria Crítica</h6>
                                <h2>{{ $estoqueCritico ?? 0 }}</h2>
                                <small>Pouco material cadastrado</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Veículos -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2 text-white"></i>Filtros
                </h5>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <form method="GET" action="{{ route('categorias.index') }}">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Todos os Status</option>
                                <option value="ATIVO" {{ request('status') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                                <option value="INATIVO" {{ request('status') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="usuario" class="form-select">
                                <option value="">Criado por</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->idUsuario }}" {{ request('usuario') == $usuario->idUsuario ? 'selected' : '' }}>
                                        {{ $usuario->nomeUsuario }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Filtrar
                                </button>
                                <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Limpar Filtros
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Mensagem de filtros ativos -->
                @if(request()->hasAny(['status', 'usuario']))
                    <div class="alert alert-secondary">
                        <i class="fas fa-filter me-2"></i>
                        <strong>Filtros ativos:</strong>
                        @if(request('status'))
                            Status: 
                            <span class="badge 
                                {{ request('status') == 'ATIVO' ? 'bg-success' :
                                (request('status') == 'INATIVO' ? 'bg-danger' : 'bg-secondary' ) }}">
                                {{ request('status') }}</span>
                        @endif
                        @if(request('usuario'))
                            @php
                                $usuarioFiltro = $usuarios->where('idUsuario', request('usuario'))->first();
                            @endphp
                            Criado por: <span class="badge bg-primary">{{ $usuarioFiltro->postograduacaoUsuario ?? '' }} {{ $usuarioFiltro->nomeUsuario ?? 'Usuário não encontrado' }}</span>
                        @endif
                    </div>
                @endif

                <!-- Tabela -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th>Criado por</th>
                                <th>Data de Criação</th>
                                <th>Data de Atualização</th>
                                <th colspan="2" style="text-align: center;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $categoria)
                            <tr>
                                <td>{{ $categoria->idCategoria }}</td>
                                <td>{{ $categoria->nomeCategoria }}</td>
                                <td>{{ $categoria->descricaoCategoria }}</td>
                                <td>
                                    <span class="badge bg-{{ $categoria->statusCategoria == 'ATIVO' ? 'success' : 'danger' }}">
                                        {{ $categoria->statusCategoria }}
                                    </span>
                                </td>
                                <td>
                                    {{ $categoria->usuario ? $categoria->usuario->nomeUsuario : 'Usuário não encontrado' }}
                                </td>
                                <td>{{ $categoria->dataCadastroCategoria->format('d/m/Y H:i') }}</td>
                                <td>{{ $categoria->dataAtualizacaoCategoria->format('d/m/Y H:i') }}</td>
                                <td colspan="2" style="text-align: center;">
                                    @if(session('usuario_logado.perfil') === 'USER')
                                        <a href="#" class="btn btn-warning btn-sm" title="Alterar" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm" title="Excluir" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @elseif(session('usuario_logado.perfil') === 'ADMIN')
                                        <a href="{{ route('categorias.buscar', $categoria->idCategoria) }}" class="btn btn-warning btn-sm" title="Alterar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('categorias.destroy', $categoria->idCategoria) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir esta categoria?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-tags fa-3x text-muted mb-3"></i><br>
                                    <span class="text-muted">Nenhuma categoria cadastrada ainda.</span>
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

@endsection
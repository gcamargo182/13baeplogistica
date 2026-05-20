@extends('template.layout')
@section('conteudo')
    
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark">
                <i class="fas fa-boxes me-2"></i>
                Gestão de Materiais
            </h2>
            @if(session('usuario_logado.perfil') === 'USER')
                <a href="#" class="btn btn-primary" onclick="alert('Você não tem permissão!')">
                    <i class="fas fa-plus me-2"></i>
                    Novo Material
                </a>
            @elseif(session('usuario_logado.perfil') === 'ADMIN')
                <a href="{{ route('materiais.cadastrar') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Novo Material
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
                                <h6 class="card-title">Total de Materiais</h6>
                                <h2>{{ $totalMateriais ?? 0 }}</h2>
                                <small>Itens cadastrados</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-boxes fa-2x"></i>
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
                                <h6 class="card-title">Materiais Ativos</h6>
                                <h2>{{ $materiaisAtivos ?? 0 }}</h2>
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
                                <h6 class="card-title">Materiais Inativos</h6>
                                <h2>{{ $materiaisInativos ?? 0 }}</h2>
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
                                <h6 class="card-title">Estoque Crítico</h6>
                                <h2>{{ $estoqueCritico ?? 0 }}</h2>
                                <small>Abaixo do mínimo</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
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
                <form method="GET" action="{{ route('materiais.index') }}">
                    <!-- Linha dos Filtros -->
                    <div class="row mb-3">                                                
                        <div class="col-md-3">
                            <select name="categoria" class="form-select">
                                <option value="">Todas as Categorias</option>
                                @if(isset($categorias))
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->idCategoria }}" {{ request('categoria') == $categoria->idCategoria ? 'selected' : '' }}>
                                            {{ $categoria->nomeCategoria }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="estoque" class="form-select">
                                <option value="">Todos os Estoques</option>
                                <option value="baixo" {{ request('estoque') == 'baixo' ? 'selected' : '' }}>Estoque Baixo</option>
                                <option value="critico" {{ request('estoque') == 'critico' ? 'selected' : '' }}>Estoque Crítico</option>
                                <option value="disponivel" {{ request('estoque') == 'disponivel' ? 'selected' : '' }}>Disponível</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">Todos os Status</option>
                                <option value="ATIVO" {{ request('status') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                                <option value="INATIVO" {{ request('status') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <input type="text" name="busca" class="form-control" placeholder="Nome ou descrição..." value="{{ request('busca') }}">
                        </div>
                    </div>
                    
                    <!-- Linha dos Botões -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Filtrar
                                </button>
                                <a href="{{ route('materiais.index') }}" class="btn btn-outline-secondary">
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
                        
                        @if(request('status'))
                            Status: 
                            <span class="badge 
                                {{ request('status') == 'ATIVO' ? 'bg-success' :
                                (request('status') == 'INATIVO' ? 'bg-danger' : 'bg-secondary' ) }}">
                                {{ request('status') }}</span>
                        @endif
                        
                        @if(request('categoria') && isset($categorias))
                            @php
                                $categoriaFiltro = collect($categorias)->where('idCategoria', request('categoria'))->first();
                            @endphp
                            Categoria:
                            <span class="badge bg-primary">
                                {{ $categoriaFiltro->nomeCategoria ?? 'Categoria não encontrada' }}
                            </span>
                        @endif
                        
                        @if(request('estoque'))
                            Estoque:
                            <span class="badge 
                                {{ request('estoque') == 'baixo' ? 'bg-warning' : 
                                (request('estoque') == 'critico' ? 'bg-danger' : 
                                (request('estoque') == 'disponivel' ? 'bg-success' : 'bg-secondary')) }}">
                                {{ request('estoque') == 'baixo' ? 'Estoque Baixo' : 
                                (request('estoque') == 'critico' ? 'Estoque Crítico' : 
                                (request('estoque') == 'disponivel' ? 'Disponível' : request('estoque'))) }}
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
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Quantidade</th>
                                <!-- <th>Categoria do Material</th> -->
                                <th>Status</th>
                                <th>Criado por</th>
                                <th>Data de Criação</th>
                                <th>Data de Atualização</th>
                                <th colspan="2" style="text-align: center;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materiais ?? [] as $material)
                            <tr class="{{ $material->quantidadeMaterial == 0 ? 'table-danger' : ($material->quantidadeMaterial < 10 ? 'table-warning' : '') }}">
                                <td>{{ $material->idMaterial }}</td>
                                <td>
                                    <strong>{{ $material->nomeMaterial }}</strong>
                                </td>
                                <td>{{ Str::limit($material->descricaoMaterial, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $material->quantidadeMaterial == 0 ? 'danger' : ($material->quantidadeMaterial < 10 ? 'warning' : 'success') }}">
                                        {{ $material->quantidadeMaterial }}
                                    </span>
                                </td>
                                <!-- <td>
                                    <span class="badge bg-primary">
                                        {{ $material->categoria->nomeCategoria ?? 'Sem categoria' }}
                                    </span>
                                </td> -->
                                <td>
                                    <span class="badge bg-{{ $material->statusMaterial == 'ATIVO' ? 'success' : 'danger' }}">
                                        {{ $material->statusMaterial }}
                                    </span>
                                </td>
                                <td>
                                    {{ $material->usuario->nomeUsuario ?? 'Usuário não encontrado' }}
                                </td>
                                <td>{{ $material->dataCadastroMaterial->format('d/m/Y H:i') }}</td>
                                <td>{{ $material->dataAtualizacaoMaterial->format('d/m/Y H:i') }}</td>
                                <td colspan="2" style="text-align: center;">
                                    @if(session('usuario_logado.perfil') === 'USER')
                                        <a href="#" class="btn btn-warning btn-sm" title="Alterar" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm" title="Excluir" onclick="alert('Você não tem permissão')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @elseif(session('usuario_logado.perfil') === 'ADMIN')
                                        <a href="{{ route('materiais.buscar', $material->idMaterial) }}" class="btn btn-warning btn-sm" title="Alterar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('materiais.destroy', $material->idMaterial) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este material?')">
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

@endsection
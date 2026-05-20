@extends('template.cadastro')

@section("conteudo-cadastro")

<div>
    <h2 class="login-title">Cadastrar novo Material</h2>
    
    <!-- Exibir erros de validação -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('materiais.salvar') }}">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control @error('nomeMaterial') is-invalid @enderror" 
                   type="text" 
                   name="nomeMaterial" 
                   placeholder="Nome do Material" 
                   value="{{ old('nomeMaterial') }}"
                   required>
            <label for="floatingInput">Nome do Material</label>
            @error('nomeMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-floating mb-3">
            <textarea class="form-control @error('descricaoMaterial') is-invalid @enderror" 
                      name="descricaoMaterial" 
                      placeholder="Descrição do Material" 
                      rows="3">{{ old('descricaoMaterial') }}</textarea>
            <label for="floatingInput">Descrição do Material</label>
            @error('descricaoMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-floating mb-3">
            <input class="form-control @error('quantidadeMaterial') is-invalid @enderror" 
                   type="number" 
                   name="quantidadeMaterial" 
                   placeholder="Quantidade de Material" 
                   value="{{ old('quantidadeMaterial') }}"
                   min="0"
                   required>
            <label for="floatingInput">Quantidade</label>
            @error('quantidadeMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-select @error('idCategoriaMaterial') is-invalid @enderror" name="idCategoriaMaterial" required>
                <option value="">Selecione a Categoria</option>
                @forelse($categorias ?? [] as $categoria)
                    <option value="{{ $categoria->idCategoria }}" {{ old('idCategoriaMaterial') == $categoria->idCategoria ? 'selected' : '' }}>
                        {{ $categoria->nomeCategoria }}
                    </option>
                @empty
                    <option value="" disabled>Nenhuma categoria disponível</option>
                @endforelse
            </select>
            @error('idCategoriaMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if(empty($categorias) || $categorias->count() == 0)
                <div class="form-text text-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Nenhuma categoria ativa encontrada. <a href="{{ route('categorias.cadastrar') }}">Cadastre uma categoria primeiro</a>.
                </div>
            @endif
        </div>

            <div class="mb-3">
            <select class="form-select @error('statusMaterial') is-invalid @enderror" name="statusMaterial" required>
                <option value="">Selecione o Status</option>
                <option value="ATIVO" {{ old('statusMaterial') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                <option value="INATIVO" {{ old('statusMaterial') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
            </select>
            @error('statusMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="row">
            <button type="submit" title="salvar" class="btn-login btn btn-primary">Cadastrar</button>
            <a href="{{ route('materiais.index') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
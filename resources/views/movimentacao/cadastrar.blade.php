@extends('template.cadastro')

@section("conteudo-cadastro")

<div>
    <h2 class="login-title">Cadastrar nova Movimentação</h2>
    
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

    <form method="POST" action="{{ route('movimentacao.salvar') }}">
        @csrf

        <div class="mb-3">
            <select class="form-select @error('idMaterial') is-invalid @enderror" name="idMaterial" required>
                <option value="">Selecione o Material que deseja movimentar</option>
                @forelse($materiais ?? [] as $material)
                    <option value="{{ $material->idMaterial }}" {{ old('idMaterial') == $material->idMaterial ? 'selected' : '' }}>
                        {{ $material->nomeMaterial }}
                    </option>
                @empty
                    <option value="" disabled>Nenhum material disponível</option>
                @endforelse
            </select>
            @error('idMaterial')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if(empty($materiais) || $materiais->count() == 0)
                <div class="form-text text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Nenhum material ativo encontrado. <a href="{{ route('materiais.cadastrar') }}">Cadastre um material primeiro</a>.
                </div>
            @endif
        </div>

        <div class="mb-3">
            <select class="form-select @error('idUsuarioRetirada') is-invalid @enderror" name="idUsuarioRetirada" required>
                <option value="">Retirado por</option>
                @forelse(($usuarios ?? collect())->whereIn('perfilUsuario', ['USER', 'ADMIN']) as $usuario)
                <option value="{{ $usuario->idUsuario }}" {{ old('idUsuarioRetirada') == $usuario->idUsuario ? 'selected' : '' }}>
                    {{ $usuario->nomeUsuario }}
                </option>
                @empty
                <option value="" disabled>Nenhum usuario disponível</option>
                @endforelse
            </select>
            @error('idUsuarioRetirada')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if(empty($usuarios) || $usuarios->count() == 0)
                <div class="form-text text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Nenhum usuário ativo encontrado. <a href="#">Cadastre um usuário primeiro</a>.
                </div>
            @endif
        </div>

        <div class="mb-3">
            <select class="form-select @error('tipoMovimentacao') is-invalid @enderror" name="tipoMovimentacao" required>
                <option value="">Selecione o Tipo de Movimentação</option>
                <option value="ENTRADA" {{ old('tipoMovimentacao') == 'ENTRADA' ? 'selected' : '' }}>Entrada</option>
                <option value="SAIDA" {{ old('tipoMovimentacao') == 'SAIDA' ? 'selected' : '' }}>Saída</option>
            </select>
            @error('tipoMovimentacao')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-floating mb-3">
            <input class="form-control @error('quantidadeMovimentacao') is-invalid @enderror" 
                   type="number" 
                   name="quantidadeMovimentacao" 
                   placeholder="Quantidade de Material" 
                   value="{{ old('quantidadeMovimentacao') }}"
                   min="0"
                   required>
            <label for="floatingInput">Quantidade de Material</label>
            @error('quantidadeMovimentacao')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-floating mb-3">
            <textarea class="form-control @error('observacaoMovimentacao') is-invalid @enderror" 
                      name="observacaoMovimentacao" 
                      placeholder="Observação da Movimentação" 
                      rows="3">{{ old('observacaoMovimentacao') }}</textarea>
            <label for="floatingInput">Observação da Movimentação</label>
            @error('observacaoMovimentacao')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <button type="submit" title="salvar" class="btn-login btn btn-primary">Cadastrar</button>
            <a href="{{ route('movimentacao.index') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
@extends('template.cadastro')

@section("conteudo-cadastro")


<div>
    <h2 class="login-title">Alterar Movimentação</h2>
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

    @if($movimentacao->statusMovimentacao === 'CONCLUIDA')
        <div class="alert alert-danger">
            Esta movimentação já foi assinada e concluída. Não é possível alterá-la.
        </div>
    @else
        <form method="POST" action="{{ route('movimentacao.alterar.post', $movimentacao->idMovimentacao) }}">
            @csrf
            <div class="mb-3">
                <select class="form-select @error('idMaterial') is-invalid @enderror" name="idMaterial" required>
                    <option value="">Selecione o Material que deseja movimentar</option>
                    @foreach($materiais as $material)
                        <option value="{{ $material->idMaterial }}" {{ old('idMaterial', $movimentacao->idMaterial) == $material->idMaterial ? 'selected' : '' }}>{{ $material->nomeMaterial }}</option>
                    @endforeach
                </select>
                @error('idMaterial')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <select class="form-select @error('idUsuarioRetirada') is-invalid @enderror" name="idUsuarioRetirada" required>
                    <option value="">Retirado por</option>
                    @foreach($usuarios->whereIn('perfilUsuario', ['USER', 'ADMIN']) as $usuario)
                        <option value="{{ $usuario->idUsuario }}" {{ old('idUsuarioRetirada', $movimentacao->idUsuarioRetirada) == $usuario->idUsuario ? 'selected' : '' }}>{{ $usuario->nomeUsuario }}</option>
                    @endforeach
                </select>
                @error('idUsuarioRetirada')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <select class="form-select @error('tipoMovimentacao') is-invalid @enderror" name="tipoMovimentacao" required>
                    <option value="">Selecione o Tipo de Movimentação</option>
                    <option value="ENTRADA" {{ old('tipoMovimentacao', $movimentacao->tipoMovimentacao) == 'ENTRADA' ? 'selected' : '' }}>Entrada</option>
                    <option value="SAIDA" {{ old('tipoMovimentacao', $movimentacao->tipoMovimentacao) == 'SAIDA' ? 'selected' : '' }}>Saída</option>
                </select>
                @error('tipoMovimentacao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-floating mb-3">
                <input class="form-control @error('quantidadeMovimentacao') is-invalid @enderror" type="number" name="quantidadeMovimentacao" placeholder="Quantidade de Material" required value="{{ old('quantidadeMovimentacao', $movimentacao->quantidadeMovimentacao) }}">
                <label for="floatingInput">Quantidade de Material</label>
                @error('quantidadeMovimentacao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-floating mb-3">
                <textarea class="form-control @error('observacaoMovimentacao') is-invalid @enderror" name="observacaoMovimentacao" placeholder="Observação da Movimentação" rows="3">{{ old('observacaoMovimentacao', $movimentacao->observacaoMovimentacao) }}</textarea>
                <label for="floatingInput">Observação da Movimentação</label>
                @error('observacaoMovimentacao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <button type="submit" title="salvar" class="btn-login btn btn-primary">Alterar</button>
                <a href="{{ route('movimentacao.index') }}" class="btn-voltar btn">Cancelar</a>
            </div>
        </form>
    @endif
</div>

@endsection
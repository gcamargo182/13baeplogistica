@extends('template.cadastro')

@section("conteudo-cadastro")

<div>
    <h2 class="login-title">Alterar Material</h2>
    <form method="POST" action="{{ route('materiais.alterar', $material->idMaterial) }}">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="nomeMaterial" placeholder="Nome do Material" required value="{{ $material->nomeMaterial }}">
            <label for="floatingInput">Selecione o Material que deseja movimentar</label>
        </div>
        <div class="form-floating mb-3">
            <textarea class="form-control" type="text" name="descricaoMaterial" placeholder="Descrição do Material" required>{{ $material->descricaoMaterial }}</textarea>
            <label for="floatingInput">Retirado por</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" type="number" name="quantidadeMaterial" placeholder="Quantidade do Material" required value="{{ $material->quantidadeMaterial }}">
            <label for="floatingInput">Selecione o Tipo de Movimentação</label>
        </div>
        <div>
            <select class="form-postograduacaoCadastro" name="statusMaterial" required>
                <option value="">Selecione o Status</option>
                <option value="ATIVO" {{ $material->statusMaterial == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                <option value="INATIVO" {{ $material->statusMaterial == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
            </select>
        </div>
        <div class="row">
            <button type="submit" title="salvar" class="btn-login btn btn-primary">Alterar</button>
            <a href="{{ route('materiais.index') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
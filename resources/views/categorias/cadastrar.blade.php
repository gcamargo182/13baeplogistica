@extends('template.cadastro')

@section("conteudo-cadastro")

<div>
    <h2 class="login-title">Cadastrar nova Categoria</h2>
    <form method="POST" action="{{ route('categoria.salvar') }}">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="nomeCategoria" placeholder="Nome da Categoria" required>
            <label for="floatingInput">Nome</label>
        </div>
        <div class="form-floating mb-3">
            <textarea class="form-control" type="text" name="descricaoCategoria" placeholder="Descrição da Categoria" required></textarea>
            <label for="floatingInput">Descrição</label>
        </div>
        <div>
            <select class="form-postograduacaoCadastro" name="statusCategoria" required>
                <option value="">Selecione o Status</option>
                <option value="ATIVO" {{ old('statusCategoria') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                <option value="INATIVO" {{ old('statusCategoria') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
            </select>
        </div>
        <div class="row">
            <button type="submit" title="salvar" class="btn-login btn btn-primary">Cadastrar</button>
            <a href="{{ route('categorias.index') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
@extends('template.cadastro')

@section("conteudo-cadastro")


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
        Esta movimentação já foi assinada e concluída.
    </div>
@else
    <form method="POST" action="{{ route('movimentacao.assinar.post', $movimentacao->idMovimentacao) }}">
        @csrf
        <div class="mb-3">
            <label for="senhaCliente">Senha do Usuário</label>
            <input type="password" name="senhaCliente" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="senhaOperador">Senha do Administrador</label>
            <input type="password" name="senhaOperador" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Concluir Movimentação</button>
    </form>
@endif

@endsection
@extends('template.login')

@section('conteudo-login')

<div>
    <h2 class="login-title">Cadastro de Usuário</h2>

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usuarios.salvar') }}">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control {{ $errors->has('nomeUsuario') ? 'is-invalid' : '' }}"
                   type="text" name="nomeUsuario" placeholder="Nome Completo"
                   value="{{ old('nomeUsuario') }}" required>
            <label>Nome</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control {{ $errors->has('cpfUsuario') ? 'is-invalid' : '' }}"
                   type="text" name="cpfUsuario" placeholder="CPF (apenas números)"
                   value="{{ old('cpfUsuario') }}" maxlength="11" required>
            <label>CPF (apenas números)</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="reUsuario" placeholder="RE (apenas números)"
                   value="{{ old('reUsuario') }}">
            <label>RE</label>
        </div>
        <div>
            <select class="form-postograduacaoCadastro" name="postograduacaoUsuario" required>
                <option value="">Selecione o Posto/Graduação</option>
                <option value="SD" {{ old('postograduacaoUsuario') == 'SD' ? 'selected' : '' }}>Sd</option>
                <option value="CB" {{ old('postograduacaoUsuario') == 'CB' ? 'selected' : '' }}>Cb</option>
                <option value="3SGT" {{ old('postograduacaoUsuario') == '3SGT' ? 'selected' : '' }}>3º Sgt</option>
                <option value="2SGT" {{ old('postograduacaoUsuario') == '2SGT' ? 'selected' : '' }}>2º Sgt</option>
                <option value="1SGT" {{ old('postograduacaoUsuario') == '1SGT' ? 'selected' : '' }}>1º Sgt</option>
                <option value="2TEN" {{ old('postograduacaoUsuario') == '2TEN' ? 'selected' : '' }}>2º Ten</option>
                <option value="1TEN" {{ old('postograduacaoUsuario') == '1TEN' ? 'selected' : '' }}>1º Ten</option>
                <option value="CAP" {{ old('postograduacaoUsuario') == 'CAP' ? 'selected' : '' }}>Cap</option>
                <option value="MAJ" {{ old('postograduacaoUsuario') == 'MAJ' ? 'selected' : '' }}>Maj</option>
                <option value="TENCEL" {{ old('postograduacaoUsuario') == 'TENCEL' ? 'selected' : '' }}>Ten Cel</option>
            </select>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control {{ $errors->has('unidadeUsuario') ? 'is-invalid' : '' }}"
                   type="text" name="unidadeUsuario" placeholder="Unidade"
                   value="{{ old('unidadeUsuario') }}" required>
            <label>Unidade</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control {{ $errors->has('emailUsuario') ? 'is-invalid' : '' }}"
                   type="email" name="emailUsuario" placeholder="E-mail"
                   value="{{ old('emailUsuario', '@policiamilitar.sp.gov.br') }}" required>
            <label>E-mail</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control {{ $errors->has('senhaUsuario') ? 'is-invalid' : '' }}"
                   id="floatingPassword" type="password" name="senhaUsuario"
                   placeholder="Senha (mínimo 6 caracteres)" required>
            <label for="floatingPassword">Senha (mínimo 6 caracteres)</label>
        </div>
        <div>
            <select class="form-perfilCadastro" name="perfilUsuario" required>
                <option value="">Selecione o Perfil</option>
                <option value="ADMIN" {{ old('perfilUsuario') == 'ADMIN' ? 'selected' : '' }}>Administrador</option>
                <option value="USER" {{ old('perfilUsuario') == 'USER' ? 'selected' : '' }}>Usuário</option>
            </select>
        </div>

        <div class="row">
            <button type="submit" title="salvar" class="btn-register btn btn-primary">Cadastrar</button>
            <a href="{{ route('login') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
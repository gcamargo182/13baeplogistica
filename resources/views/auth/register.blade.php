@extends('template.login')

@section('conteudo-login')

<div>
    <h2 class="login-title">Cadastro de Usuário</h2>
    <form method="POST" action="#">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="nome" placeholder="Nome Completo" required>
            <label for="floatingInput">Nome</label>            
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="cpf" placeholder="CPF (apenas números)" required>
            <label for="floatingInput">CPF</label>            
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="re" placeholder="RE (apenas números)" required>
            <label for="floatingInput">RE</label>            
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
            <input class="form-control" type="text" name="unidade" placeholder="Unidade" required>
            <label for="floatingInput">Unidade</label>            
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="email" placeholder="E-mail" required>
            <label for="floatingInput">E-mail</label>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" id="floatingPassword" type="password" name="password" placeholder="Senha (mínimo 6 caracteres)" required>
            <label for="floatingPassword">Senha</label>
        </div>
        <div>
            <select class="form-perfilCadastro" name="perfilUsuario" required>
                <option value="">Selecione o Perfil</option>
                <option value="ADMIN" {{ old('perfilUsuario') == 'ADMIN' ? 'selected' : '' }}>Administrador</option>
                <option value="USER" {{ old('perfilUsuario') == 'USER' ? 'selected' : '' }}>Usuário</option>
            </select>
        </div>

        <div class="row">
            <button type="submit" class="btn-login btn btn-primary">Cadastrar</button>
            <a href="{{ route('login') }}" class="btn-voltar btn">Cancelar</a>
        </div>
    </form>
</div>

@endsection
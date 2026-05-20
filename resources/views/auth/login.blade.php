@extends('template.login')

@section('conteudo-login')

<div>
    <h2 class="login-title">Área Restrita</h2>
    
    @if($errors->has('login'))
        <div class="alert alert-danger">
            {{ $errors->first('login') }}
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="form-floating mb-3">
            <input class="form-control" id="floatingInput" type="text" name="cpf" placeholder="CPF (apenas números)" value="{{ old('cpf') }}" required autofocus maxlength="11">
            <label for="floatingInput">CPF</label>
            @error('cpf')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-floating mb-3">
            <input class="form-control" id="floatingPassword" type="password" name="password" placeholder="Senha" required minlength="6">
            <label for="floatingPassword">Senha</label>
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <div>
          <a class="link-login" href="#" onclick="alert('Em desenvolvimento')" >Esqueci minha senha</a>
          <a class="link-login" href="{{ route('usuarios.register') }}">Criar novo usuário</a>
        </div>
        <div class="row">
          <button type="submit" class="btn-login btn btn-primary">Entrar</button>
          <a href="{{ route('home') }}" class="btn-voltar btn">Voltar</a>
        </div>
    </form>
</div>

@endsection
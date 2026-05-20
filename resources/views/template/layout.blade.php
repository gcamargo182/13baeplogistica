<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>13ºBAEP</title>
    <!-- <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"> -->
    <link rel="icon" type="image/png" href="{{ asset('brasao_logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
    @stack('styles')

<body class="body-bg">

@if(session('success'))
    <script>
        alert(@json(session('success')));
    </script>
@endif

<nav class="header">
    <a href="{{ route('home') }}" class="header-logo-link">
        <img src="{{ asset('brasao_logo.png') }}" alt="13baep" class="header-logo">
    </a>
    <div class="header-user row">
        @if(session()->has('usuario_logado'))
            <div class="d-flex align-items-center">
                <span class="username-login me-3">
                    <i class="icon-username fas fa-user-circle me-1"></i>
                    {{ session('usuario_logado.nome') }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="inline" title="Sair">
                    @csrf
                    <button type="submit" class="btn-sair btn btn-danger">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        Sair
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}" class="header-login-icon">
                <i class="fas fa-lock"></i>
            </a>
        @endif
    </div>
</nav>

<ul class="menu">
      <li title="Menu"><a href="#" class="fas fa-bars menu-button">menu</a></li>
        <li title="Home">
            @if(session()->has('usuario_logado'))
                <a href="{{ route('home') }}" class="fas fa-home">Home</a>
            @else
                <a href="#" onclick="alert('Efetuar login para acessar')" class="fas fa-home">Home</a>
            @endif
        </li>
        <li title="Pesquisar">
            @if(session()->has('usuario_logado'))
                <a href="{{ route('pesquisa.index') }}" class="fas fa-search">Pesquisar</a>
            @else
                <a href="#" onclick="alert('Efetuar login para acessar')" class="fas fa-search">Pesquisar</a>
            @endif
        </li>
        <li title="Painel Administrativo">
            @if(session()->has('usuario_logado'))
                <a href="{{ route('painelAdministrativo.index') }}" class="fas fa-cogs">Painel Administrativo</a>
            @else
                <a href="#" onclick="alert('Efetuar login para acessar')" class="fas fa-cogs">Painel Administrativo</a>
            @endif
        </li>
</ul>
    
<ul class="menu-bar">
    <li title="Menu"><a href="#" class="menu-button">Menu</a></li>
    <li title="Categorias">
    @if(session()->has('usuario_logado'))
        <a href="{{ route('categorias.index') }}">Categorias</a>
    @else
        <a href="#" onclick="alert('Efetuar login para acessar')">Categorias</a>
    @endif
    </li>
    <li title="Materiais">
    @if(session()->has('usuario_logado'))
        <a href="{{ route('materiais.index') }}">Materiais</a>
    @else
        <a href="#" onclick="alert('Efetuar login para acessar')">Materiais</a>
    @endif
    </li>
    <li title="Movimentação">
    @if(session()->has('usuario_logado'))
        <a href="{{ route('movimentacao.index') }}">Movimentação</a>
    @else
        <a href="#" onclick="alert('Efetuar login para acessar')">Movimentação</a>
    @endif
    </li>
    <li title="Relatórios">
    @if(session()->has('usuario_logado'))
        <a href="{{ route('relatorios.index') }}">Relatórios</a>
    @else
        <a href="#" onclick="alert('Efetuar login para acessar')">Relatórios</a>
    @endif
    </li>
</ul>

<main class="main-content with-sidebar">
    <div class="container">
        @yield('conteudo')
    </div>
</main>

<footer class="footer">
    <p> 2025 &copy; Telemática do 13º BAEP - Todos os direitos reservados</p>
</footer>

    <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script>   
    // Inicializar tooltips do Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<script>

    // Versão que funciona com ou sem jQuery
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== MENU DEBUG VANILLA JS ===');
    
    const menuBar = document.querySelector('.menu-bar');
    const menuButtons = document.querySelectorAll('.menu-button');
    
    console.log('Menu-bar encontrado:', !!menuBar);
    console.log('Botões encontrados:', menuButtons.length);
    
    // Função de toggle
    function toggleMenu() {
        console.log('=== TOGGLE EXECUTADO ===');
        
        if (menuBar.classList.contains('open')) {
            menuBar.classList.remove('open');
            menuBar.style.width = '0px';
            menuBar.style.height = '0px';
            menuBar.style.setProperty('width', '0px', 'important');
            menuBar.style.setProperty('height', '0px', 'important');
            console.log('❌ Menu FECHADO');
        } else {
            menuBar.classList.add('open');
            menuBar.style.width = '14em';
            menuBar.style.height = 'calc(100vh - 100px)';
            menuBar.style.setProperty('width', '14em', 'important');
            menuBar.style.setProperty('height', 'calc(100vh - 100px)', 'important');
            console.log('✅ Menu ABERTO - Largura: 14em');
        }
        
        console.log('Classes atuais:', menuBar.className);
        console.log('Largura atual:', window.getComputedStyle(menuBar).width);
    }
    
    // Event listeners nos botões - MÚLTIPLAS ESTRATÉGIAS
    menuButtons.forEach(function(button, index) {
        console.log('Adicionando listener ao botão', index + 1, ':', button.textContent.trim());
        
        // Estratégia 1: Click normal
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('=== CLIQUE DETECTADO (click) ===', button.textContent.trim());
            toggleMenu();
        });
        
        // Estratégia 2: Mousedown como backup
        button.addEventListener('mousedown', function(e) {
            e.preventDefault();
            console.log('=== MOUSEDOWN DETECTADO ===', button.textContent.trim());
            setTimeout(toggleMenu, 50);
        });
    });
    
    // Estratégia 3: Event delegation no documento
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('menu-button') || 
            e.target.closest('.menu-button')) {
            e.preventDefault();
            e.stopPropagation();
            console.log('=== CLIQUE DELEGADO ===', e.target.textContent.trim());
            toggleMenu();
        }
    });
    
    // Estratégia 4: Onclick direto nos elementos (força bruta)
    setTimeout(function() {
        document.querySelectorAll('.menu-button').forEach(function(btn) {
            btn.onclick = function(e) {
                e.preventDefault();
                console.log('=== ONCLICK FORÇADO ===', btn.textContent.trim());
                toggleMenu();
                return false;
            };
        });
    }, 1000);
    
    // Função global para teste
    window.testarMenuManual = toggleMenu;
    
    console.log('=== SETUP COMPLETO ===');
    console.log('Para testar: testarMenuManual()');
});

// Backup com jQuery se disponível
if (typeof $ !== 'undefined') {
    $(document).ready(function() {
        console.log('jQuery também disponível, versão:', $.fn.jquery);
    });
}

</script>    
    @stack('scripts')
</body>
</html>
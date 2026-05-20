<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\MateriaisController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\RelatoriosController;
use App\Http\Controllers\PainelAdministrativoController;
use Illuminate\Support\Facades\Route;

    // Rota para testar o layout inicial
    Route::get('/layout', function () {
    return view('template.layout');
    });

    // Rota para ir da HOME para o LOGIN
    Route::get('/login', function () {
    return view('auth.login');
    })->name('login');

    // Rota para ir do LOGIN para a HOME
    Route::get('/', function () {
    // Se usuário está logado, redireciona para dashboard
    if (session()->has('usuario_logado')) {
        return redirect()->route('dashboard');
    }
    
    // Se não está logado, mostra página inicial
    return view('index');
    })->name('home');

    // Grupo de rotas protegidas
    Route::middleware(['usuario.logado'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $totalMateriais        = \App\Models\Material::where('statusMaterial', 'ATIVO')->count();
        $estoqueCritico        = \App\Models\Material::where('statusMaterial', 'ATIVO')->where('quantidadeMaterial', 0)->count();
        $estoqueBaixo          = \App\Models\Material::where('statusMaterial', 'ATIVO')->where('quantidadeMaterial', '>', 0)->where('quantidadeMaterial', '<', 10)->count();
        $movimentacoesPendentes = \App\Models\Movimentacao::where('statusMovimentacao', 'PENDENTE')->count();
        $movimentacoesHoje     = \App\Models\Movimentacao::whereDate('dataMovimentacao', today())->count();
        $entradasHoje          = \App\Models\Movimentacao::whereDate('dataMovimentacao', today())->where('tipoMovimentacao', 'ENTRADA')->count();
        $saidasHoje            = \App\Models\Movimentacao::whereDate('dataMovimentacao', today())->where('tipoMovimentacao', 'SAIDA')->count();
        $totalUsuarios         = \App\Models\Usuario::where('statusUsuario', 'ATIVO')->count();

        $ultimasMovimentacoes  = \App\Models\Movimentacao::with(['material', 'usuario', 'usuarioRetirada'])
                                    ->orderBy('dataCadastroMovimentacao', 'desc')
                                    ->limit(5)
                                    ->get();

        $materiaisCriticos     = \App\Models\Material::where('statusMaterial', 'ATIVO')
                                    ->where('quantidadeMaterial', '<=', 5)
                                    ->with('categoria')
                                    ->orderBy('quantidadeMaterial')
                                    ->limit(6)
                                    ->get();

        // Dados para o gráfico: últimos 6 meses
        $graficoMeses    = [];
        $graficoEntradas = [];
        $graficoSaidas   = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = \Carbon\Carbon::now()->subMonths($i);
            $graficoMeses[]    = $mes->translatedFormat('M/y');
            $graficoEntradas[] = \App\Models\Movimentacao::where('tipoMovimentacao', 'ENTRADA')
                ->whereYear('dataMovimentacao', $mes->year)
                ->whereMonth('dataMovimentacao', $mes->month)
                ->count();
            $graficoSaidas[]   = \App\Models\Movimentacao::where('tipoMovimentacao', 'SAIDA')
                ->whereYear('dataMovimentacao', $mes->year)
                ->whereMonth('dataMovimentacao', $mes->month)
                ->count();
        }

        return view('dashboard', compact(
            'totalMateriais',
            'estoqueCritico',
            'estoqueBaixo',
            'movimentacoesPendentes',
            'movimentacoesHoje',
            'entradasHoje',
            'saidasHoje',
            'totalUsuarios',
            'ultimasMovimentacoes',
            'materiaisCriticos',
            'graficoMeses',
            'graficoEntradas',
            'graficoSaidas'
        ));
    })->name('dashboard');

    // Pesquisa
    Route::get('/pesquisa', function () {
        return view('pesquisa.index');
    })->name('pesquisa.index');

    // Painel Administrativo
    Route::get('/painelAdministrativo', [PainelAdministrativoController::class, 'index'])->name('painelAdministrativo.index');
    Route::patch('/painel/usuarios/{id}/status',  [PainelAdministrativoController::class, 'toggleStatus'])->name('painel.toggleStatus');
    Route::patch('/painel/usuarios/{id}/perfil',  [PainelAdministrativoController::class, 'alterarPerfil'])->name('painel.alterarPerfil');
    Route::patch('/painel/usuarios/{id}/senha',   [PainelAdministrativoController::class, 'redefinirSenha'])->name('painel.redefinirSenha');
    Route::patch('/painel/categorias/{id}/reativar', [PainelAdministrativoController::class, 'reativarCategoria'])->name('painel.reativarCategoria');
    Route::patch('/painel/materiais/{id}/estoque-minimo', [PainelAdministrativoController::class, 'salvarEstoqueMinimo'])->name('painel.estoqueMinimo');
    Route::post('/painel/materiais/estoque-minimo-lote', [PainelAdministrativoController::class, 'salvarEstoqueMinimoLote'])->name('painel.estoqueMinimo.lote');
    
    // Movimentação
    Route::get('/movimentacao', function () {
        return view('movimentacao.index');
    })->name('movimentacao.index');

    // Rota POST para SALVAR MOVIMENTACAO
    Route::post('/movimentacao/salvar',
    [\App\Http\Controllers\MovimentacaoController::class, 'salvarMovimentacao']
    )->name('movimentacao.salvar');

    Route::get('/movimentacao/cadastrar', [MovimentacaoController::class, 'cadastrarMovimentacao'])->name('movimentacao.cadastrar');

    Route::get('/movimentacao', [MovimentacaoController::class, 'index'])->name('movimentacao.index');

    Route::get('/movimentacao/buscar/{id}', [MovimentacaoController::class, 'buscarMovimentacao'])->name('movimentacao.buscar');

    Route::delete('/movimentacao/excluir/{id}', [MovimentacaoController::class, 'excluirMovimentacao'])->name('movimentacao.excluir');

    Route::get('/movimentacao/assinar/{id}', [MovimentacaoController::class, 'assinarMovimentacao'])->name('movimentacao.assinar');

    Route::get('/movimentacao/alterar/{id}', [MovimentacaoController::class, 'alterarMovimentacao'])->name('movimentacao.alterar');

    Route::post('/movimentacao/alterar/{id}', [MovimentacaoController::class, 'alterarMovimentacaoPost'])->name('movimentacao.alterar.post');

    Route::delete('/movimentacao/{movimentacao}', [MovimentacaoController::class, 'destroy'])->name('movimentacao.destroy');
    
    // Movimentação

    // Categorias
    Route::get('/categorias', [CategoriasController::class, 'index'])->name('categorias.index');

    // Rota GET para formulario de cadastro de CATEGORIAS
    Route::get('/categorias/cadastrar',function(){

    return view('categorias.cadastrar');

    })->name('categorias.cadastrar');

    // Rota POST para SALVAR CATEGORIA
    Route::post('/categorias/salvar',
    [CategoriasController::class, 'salvarCategoria']
    )->name('categoria.salvar');

    // Rota GET para buscar CATEGORIA
    Route::get('/categorias/alterar/{id}',
    [CategoriasController::class, 'buscarCategoria']
    )->name('categorias.buscar');

    // Rota POST para ALTERAR CATEGORIA
    Route::post('/categorias/alterar/{id}',
    [CategoriasController::class, 'alterarCategoria']
    )->name('categorias.alterar');

    Route::delete('/categorias/{categoria}', [CategoriasController::class, 'destroy'])->name('categorias.destroy');
    
    // Materiais/Produtos
    Route::get('/materiais', [MateriaisController::class, 'index'])->name('materiais.index');

    // Rota GET para formulario de cadastro de MATERIAIS
    Route::get('/materiais/cadastrar', [MateriaisController::class, 'cadastrar'])->name('materiais.cadastrar');

    // Rota POST para SALVAR MATERIAIS
    Route::post('/materiais/salvar',
    [MateriaisController::class, 'salvarMaterial']
    )->name('materiais.salvar');

    // Rota GET para buscar MATERIAIS
    Route::get('/materiais/alterar/{id}',
    [MateriaisController::class, 'buscarMaterial']
    )->name('materiais.buscar');

    // Rota POST para ALTERAR MATERIAIS
    Route::post('/materiais/alterar/{id}',
    [MateriaisController::class, 'alterarMaterial']
    )->name('materiais.alterar');

    Route::delete('/materiais/{material}', [MateriaisController::class, 'destroy'])->name('materiais.destroy');
    
    // Relatórios
    Route::get('/relatorios',       [RelatoriosController::class, 'index'])->name('relatorios.index');
    Route::get('/relatorios/pdf',   [RelatoriosController::class, 'exportarPDF'])->name('relatorios.pdf');
    Route::get('/relatorios/excel', [RelatoriosController::class, 'exportarExcel'])->name('relatorios.excel');

    // Recibo individual de movimentação
    Route::get('/movimentacao/{id}/recibo', [MovimentacaoController::class, 'gerarRecibo'])->name('movimentacao.recibo');

});

// Rota para cadastrar usuários
Route::get('/usuarios/register',function(){

    return view('usuarios.register');

})->name('usuarios.register');

// Rota para salvar usuários
Route::post('/usuarios/salvar',
[UsuariosController::class, 'salvarUsuarios']
)->name('usuarios.salvar');

// Rotas de autenticação
Route::post('/login', [UsuariosController::class, 'login'])->name('login.post');
Route::post('/logout', [UsuariosController::class, 'logout'])->name('logout');

//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['usuario.logado'])->name('dashboard');

// Rotas de Assinatura de movimentação
Route::post('/movimentacao/assinar/{id}', [MovimentacaoController::class, 'assinarMovimentacaoPost'])->name('movimentacao.assinar.post');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php'; // Comentado para usar autenticação personalizada

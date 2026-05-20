<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Material;
use App\Models\Categoria;
use App\Models\Movimentacao;
use Illuminate\Support\Facades\Hash;

class PainelAdministrativoController extends Controller
{
    // ─── Página principal ────────────────────────────────────────────────────
    public function index()
    {
        // Cards
        $totalUsuarios       = Usuario::count();
        $usuariosAtivos      = Usuario::where('statusUsuario', 'ATIVO')->count();
        $usuariosInativos    = Usuario::where('statusUsuario', 'INATIVO')->count();
        $totalAdmins         = Usuario::where('perfilUsuario', 'ADMIN')->where('statusUsuario', 'ATIVO')->count();
        $totalUsers          = Usuario::where('perfilUsuario', 'USER')->where('statusUsuario', 'ATIVO')->count();
        $categoriasAtivas    = Categoria::where('statusCategoria', 'ATIVO')->count();
        $semEstoqueMinimo    = Material::where('statusMaterial', 'ATIVO')->where('estoqueMinimo', 0)->count();
        $estoqueCritico      = Material::where('statusMaterial', 'ATIVO')
                                ->where('estoqueMinimo', '>', 0)
                                ->whereColumn('quantidadeMaterial', '<=', 'estoqueMinimo')
                                ->count();

        // Bloco 1 — lista de usuários
        $usuarios = Usuario::orderBy('statusUsuario')->orderBy('nomeUsuario')->get();

        // Bloco 3 — categorias inativas
        $categoriasInativas  = Categoria::where('statusCategoria', 'INATIVO')->get();

        // Bloco 3 — materiais para configurar estoque mínimo
        $materiais = Material::with('categoria')
            ->where('statusMaterial', 'ATIVO')
            ->orderBy('nomeMaterial')
            ->get();

        return view('painelAdministrativo.index', compact(
            'totalUsuarios', 'usuariosAtivos', 'usuariosInativos',
            'totalAdmins', 'totalUsers',
            'categoriasAtivas', 'semEstoqueMinimo', 'estoqueCritico',
            'usuarios', 'categoriasInativas', 'materiais'
        ));
    }

    // ─── Bloco 1: Ativar / Inativar usuário ──────────────────────────────────
    public function toggleStatus($id)
    {
        $usuario = Usuario::findOrFail($id);

        // Impede o próprio admin de se inativar
        if ($usuario->idUsuario === session('usuario_logado.id')) {
            return back()->with('error', 'Você não pode inativar sua própria conta.');
        }

        $usuario->statusUsuario = $usuario->statusUsuario === 'ATIVO' ? 'INATIVO' : 'ATIVO';
        $usuario->save();

        $msg = $usuario->statusUsuario === 'ATIVO' ? 'Usuário ativado.' : 'Usuário inativado.';
        return back()->with('success', $msg);
    }

    // ─── Bloco 1: Alterar perfil ──────────────────────────────────────────────
    public function alterarPerfil(Request $request, $id)
    {
        $request->validate(['perfil' => 'required|in:ADMIN,USER']);

        $usuario = Usuario::findOrFail($id);

        if ($usuario->idUsuario === session('usuario_logado.id')) {
            return back()->with('error', 'Você não pode alterar seu próprio perfil.');
        }

        $usuario->perfilUsuario = $request->perfil;
        $usuario->save();

        return back()->with('success', 'Perfil de ' . $usuario->nomeUsuario . ' alterado para ' . $request->perfil . '.');
    }

    // ─── Bloco 1: Redefinir senha ─────────────────────────────────────────────
    public function redefinirSenha(Request $request, $id)
    {
        $request->validate([
            'novaSenha' => 'required|string|min:6',
        ], [
            'novaSenha.required' => 'Informe a nova senha.',
            'novaSenha.min'      => 'A senha deve ter no mínimo 6 caracteres.',
        ]);

        $usuario = Usuario::findOrFail($id);
        $usuario->senhaUsuario = Hash::make($request->novaSenha);
        $usuario->save();

        return back()->with('success', 'Senha de ' . $usuario->nomeUsuario . ' redefinida com sucesso.');
    }

    // ─── Bloco 3: Reativar categoria inativa ─────────────────────────────────
    public function reativarCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->statusCategoria = 'ATIVO';
        $categoria->save();

        return back()->with('success', 'Categoria "' . $categoria->nomeCategoria . '" reativada.');
    }

    // ─── Bloco 3: Salvar estoque mínimo de um material ───────────────────────
    public function salvarEstoqueMinimo(Request $request, $id)
    {
        $request->validate([
            'estoqueMinimo' => 'required|integer|min:0',
        ], [
            'estoqueMinimo.required' => 'Informe o estoque mínimo.',
            'estoqueMinimo.min'      => 'O valor deve ser 0 ou maior.',
        ]);

        $material = Material::findOrFail($id);
        $material->estoqueMinimo = $request->estoqueMinimo;
        $material->save();

        return back()->with('success', 'Estoque mínimo de "' . $material->nomeMaterial . '" atualizado.');
    }

    // ─── Bloco 3: Salvar estoque mínimo de todos os materiais (lote) ─────────
    public function salvarEstoqueMinimoLote(Request $request)
    {
        $request->validate([
            'estoques'   => 'required|array',
            'estoques.*' => 'required|integer|min:0',
        ]);

        $total = 0;
        foreach ($request->estoques as $id => $valor) {
            $material = Material::find($id);
            if ($material) {
                $material->estoqueMinimo = $valor;
                $material->save();
                $total++;
            }
        }

        return back()->with('success', "Estoque mínimo atualizado para {$total} material(is).");
    }
}

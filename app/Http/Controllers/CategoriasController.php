<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriasController extends Controller
{
    public function salvarCategoria(Request $request)
    {
        // Validar os dados
        $request->validate([
            'nomeCategoria' => 'required|string|max:100',
            'descricaoCategoria' => 'nullable|string|max:500',
            'statusCategoria' => 'in:ATIVO,INATIVO'
        ], [
            'nomeCategoria.required' => 'Nome da categoria é obrigatório',
            'nomeCategoria.max' => 'Nome deve ter no máximo 100 caracteres',
            'descricaoCategoria.max' => 'Descrição deve ter no máximo 500 caracteres'
        ]);

        // Criar nova categoria
        $categoria = new Categoria();
        $categoria->idUsuario = session('usuario_logado.id');
        $categoria->nomeCategoria = $request->nomeCategoria;
        $categoria->descricaoCategoria = $request->descricaoCategoria;
        $categoria->statusCategoria = $request->statusCategoria ?? 'ATIVO';
        $categoria->save();

        return redirect()->route('categorias.index')->with('success', 'Categoria cadastrada com sucesso!');
    }

    public function index(Request $request)
    {
        // Query base
        $query = Categoria::with('usuario');
        
        // Aplicar filtros se existirem
        if ($request->filled('status')) {
            $query->where('statusCategoria', $request->status);
        }
        
        if ($request->filled('usuario')) {
            $query->where('idUsuario', $request->usuario);
        }
        
        // Buscar categorias filtradas
        $categorias = $query->get();
        
        // Buscar todos os usuários que criaram categorias para o filtro
        $usuarios = \App\Models\Usuario::whereHas('categorias')->get();
    
        // Definir limite para categoria crítica
        $limiteCritico = 3; // Exemplo: menos de 3 materiais

        $totalCategorias = $categorias->count();
        $categoriasAtivas = $categorias->where('statusCategoria', 'ATIVO')->count();
        $categoriasInativas = $categorias->where('statusCategoria', 'INATIVO')->count();
        $categoriasCriticas = Categoria::withCount('materiais')
            ->get()
            ->filter(function($cat) use ($limiteCritico) {
                return $cat->materiais_count < $limiteCritico;
            });
        $estoqueCritico = $categoriasCriticas->count();

        return view('categorias.index', compact(
            'categorias', 
            'usuarios',
            'totalCategorias', 
            'categoriasAtivas', 
            'categoriasInativas',
            'estoqueCritico'
        ));
    }

    public function buscarCategoria($id){
        
        $categorias = Categoria::find($id);
        
        if(!$categorias) {
            return redirect()->route('categorias.index')->with('error', 'Categoria não encontrada');
        }

        return view('categorias.alterar', compact('categorias'));
    }

    public function alterarCategoria(Request $request, $id)
    {
        // Validar os dados
        $request->validate([
            'nomeCategoria' => 'required|string|max:100',
            'descricaoCategoria' => 'nullable|string|max:500',
            'statusCategoria' => 'required|in:ATIVO,INATIVO'
        ], [
            'nomeCategoria.required' => 'Nome da categoria é obrigatório',
            'nomeCategoria.max' => 'Nome deve ter no máximo 100 caracteres',
            'descricaoCategoria.max' => 'Descrição deve ter no máximo 500 caracteres',
            'statusCategoria.required' => 'Status é obrigatório'
        ]);

        // Buscar a categoria
        $categoria = Categoria::find($id);
        
        if (!$categoria) {
            return redirect()->route('categorias.index')->with('error', 'Categoria não encontrada');
        }

        // Atualizar a categoria
        $categoria->nomeCategoria = $request->nomeCategoria;
        $categoria->descricaoCategoria = $request->descricaoCategoria;
        $categoria->statusCategoria = $request->statusCategoria;
        $categoria->save();

        return redirect()->route('categorias.index')->with('success', 'Categoria alterada com sucesso!');
    }
    
    public function destroy($id) {
        $categoria = Categoria::find($id);
            if (!$categoria) {
            return redirect()->route('categorias.index')->with('error', 'Categoria não encontrada');
        }
        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoria excluída com sucesso!');
    }
}
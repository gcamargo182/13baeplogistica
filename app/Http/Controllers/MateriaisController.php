<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Categoria;
use App\Models\Usuario;

class MateriaisController extends Controller
{
    public function salvarMaterial(Request $request)
    {
        // Validar os dados
        $request->validate([
            'nomeMaterial' => 'required|string|max:255',
            'descricaoMaterial' => 'nullable|string|max:500',
            'quantidadeMaterial' => 'required|integer|min:0',
            'idCategoriaMaterial' => 'required|exists:categoria_materiais,idCategoria',
            'statusMaterial' => 'required|in:ATIVO,INATIVO'
        ], [
            'nomeMaterial.required' => 'Nome do material é obrigatório',
            'nomeMaterial.max' => 'Nome deve ter no máximo 255 caracteres',
            'descricaoMaterial.max' => 'Descrição deve ter no máximo 500 caracteres',
            'quantidadeMaterial.required' => 'Quantidade é obrigatória',
            'quantidadeMaterial.min' => 'Quantidade deve ser maior ou igual a 0',
            'idCategoriaMaterial.required' => 'Categoria é obrigatória',
            'idCategoriaMaterial.exists' => 'Categoria selecionada não existe',
            'statusMaterial.required' => 'Status é obrigatório'
        ]);

        // Criar novo material
        $material = new Material();
        $material->idUsuario = session('usuario_logado.id');
        $material->nomeMaterial = $request->nomeMaterial;
        $material->descricaoMaterial = $request->descricaoMaterial;
        $material->quantidadeMaterial = $request->quantidadeMaterial;
        $material->idCategoriaMaterial = $request->idCategoriaMaterial;
        $material->statusMaterial = $request->statusMaterial;
        $material->save();

        return redirect()->route('materiais.index')->with('success', 'Material cadastrado com sucesso!');
    }

    public function cadastrar()
    {
        // Buscar todas as categorias ativas para o select
        $categorias = Categoria::where('statusCategoria', 'ATIVO')->get();
        
        return view('materiais.cadastrar', compact('categorias'));
    }

    public function index(Request $request)
    {
        // Query base com relacionamentos
        $query = Material::with(['categoria', 'usuario']);
        
        // Aplicar filtros se existirem
        if ($request->filled('status')) {
            $query->where('statusMaterial', $request->status);
        }
        
        if ($request->filled('categoria')) {
            $query->where('idCategoriaMaterial', $request->categoria);
        }
        
        if ($request->filled('estoque')) {
            switch ($request->estoque) {
                case 'baixo':
                    $query->where('quantidadeMaterial', '>', 0)
                          ->where('quantidadeMaterial', '<', 10);
                    break;
                case 'critico':
                    $query->where('quantidadeMaterial', '=', 0);
                    break;
                case 'disponivel':
                    $query->where('quantidadeMaterial', '>', 0);
                    break;
            }
        }
        
        if ($request->filled('busca')) {
            $query->where(function($q) use ($request) {
                $q->where('nomeMaterial', 'LIKE', '%' . $request->busca . '%')
                  ->orWhere('descricaoMaterial', 'LIKE', '%' . $request->busca . '%');
            });
        }
        
        if ($request->filled('codigo')) {
            $query->where('idMaterial', $request->codigo);
        }
        
        // Buscar materiais filtrados
        $materiais = $query->get();

        // Buscar todas as categorias para o filtro
        $categorias = Categoria::where('statusCategoria', 'ATIVO')->get();

        // Calcular estatísticas sempre do banco (independente dos filtros)
        $totalMateriais   = Material::count();
        $materiaisAtivos  = Material::where('statusMaterial', 'ATIVO')->count();
        $materiaisInativos = Material::where('statusMaterial', 'INATIVO')->count();
        $estoqueBaixo     = Material::where('statusMaterial', 'ATIVO')
                                    ->where('quantidadeMaterial', '>', 0)
                                    ->where('quantidadeMaterial', '<', 10)->count();
        $estoqueCritico   = Material::where('statusMaterial', 'ATIVO')
                                    ->where('estoqueMinimo', '>', 0)
                                    ->whereColumn('quantidadeMaterial', '<=', 'estoqueMinimo')
                                    ->count();
    
        return view('materiais.index', compact(
            'materiais', 
            'categorias',
            'totalMateriais', 
            'materiaisAtivos', 
            'materiaisInativos',
            'estoqueBaixo',
            'estoqueCritico'
        ));
    }

    public function buscarMaterial($id)
    {
        $material = Material::find($id);
        
        if (!$material) {
            return redirect()->route('materiais.index')->with('error', 'Material não encontrado');
        }

        $categorias = Categoria::where('statusCategoria', 'ATIVO')->get();

        return view('materiais.alterar', compact('material', 'categorias'));
    }

    public function alterarMaterial(Request $request, $id)
    {
        // Validar os dados
        $request->validate([
            'nomeMaterial' => 'required|string|max:255',
            'descricaoMaterial' => 'nullable|string|max:500',
            'quantidadeMaterial' => 'required|integer|min:0',
            'idCategoriaMaterial' => 'required|exists:categoria_materiais,idCategoria',
            'statusMaterial' => 'required|in:ATIVO,INATIVO'
        ], [
            'nomeMaterial.required' => 'Nome do material é obrigatório',
            'nomeMaterial.max' => 'Nome deve ter no máximo 255 caracteres',
            'quantidadeMaterial.required' => 'Quantidade é obrigatória',
            'quantidadeMaterial.min' => 'Quantidade deve ser maior ou igual a 0',
            'idCategoriaMaterial.required' => 'Categoria é obrigatória',
            'statusMaterial.required' => 'Status é obrigatório'
        ]);

        // Buscar o material
        $material = Material::find($id);
        
        if (!$material) {
            return redirect()->route('materiais.index')->with('error', 'Material não encontrado');
        }

        // Atualizar o material
        $material->nomeMaterial = $request->nomeMaterial;
        $material->descricaoMaterial = $request->descricaoMaterial;
        $material->quantidadeMaterial = $request->quantidadeMaterial;
        $material->idCategoriaMaterial = $request->idCategoriaMaterial;
        $material->statusMaterial = $request->statusMaterial;
        $material->save();

        return redirect()->route('materiais.index')->with('success', 'Material alterado com sucesso!');
    }

    public function destroy($id) {
        $material = Material::find($id);
            if (!$material) {
                return redirect()->route('materiais.index')->with('error', 'Material não encontrado');
            }
        $material->delete();
        return redirect()->route('materiais.index')->with('success', 'Material excluído com sucesso!');
    }
}
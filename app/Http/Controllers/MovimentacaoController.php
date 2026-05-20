<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;      // Model de usuários
use App\Models\Material;    // Model de materiais
use App\Models\Movimentacao; // Model de movimentações
use Barryvdh\DomPDF\Facade\Pdf;

class MovimentacaoController extends Controller
{
    public function salvarMovimentacao(Request $request)
    {
        // Validar os dados
        $request->validate([
            'idMaterial' => 'required|integer|exists:materiais,idMaterial',
            'idUsuarioRetirada' => 'required|integer|exists:usuarios,idUsuario',
            'tipoMovimentacao' => 'required|in:ENTRADA,SAIDA',
            'quantidadeMovimentacao' => 'required|integer|min:1',
            'observacaoMovimentacao' => 'nullable|string|max:65535',
            'autenticacaoOperadorMovimentacao' => 'nullable|string|max:255',
            'autenticacaoClienteMovimentacao' => 'nullable|string|max:255',
            'recibo_path' => 'nullable|string|max:255'
        ], [
            'idMaterial.required' => 'Material é obrigatório',
            'idUsuarioRetirada.required' => 'Usuário é obrigatório',
            'tipoMovimentacao.required' => 'Tipo de movimentação é obrigatório',
            'statusMovimentacao.required' => 'Status é obrigatório',
            'quantidadeMovimentacao.required' => 'Quantidade é obrigatória',
            'quantidadeMovimentacao.min' => 'Quantidade deve ser maior que zero',
            'dataMovimentacao.required' => 'Data da movimentação é obrigatória'
        ]);

        // Criar nova movimentacao
        $movimentacao = new Movimentacao();
        $movimentacao->idUsuario = session('usuario_logado.id'); // operador ADMIN capturado da sessão
        $movimentacao->idMaterial = $request->idMaterial;
        $movimentacao->idUsuarioRetirada = $request->idUsuarioRetirada; // USER
        $movimentacao->tipoMovimentacao = $request->tipoMovimentacao;
        $movimentacao->statusMovimentacao = 'PENDENTE';
        $movimentacao->quantidadeMovimentacao = $request->quantidadeMovimentacao;
        $movimentacao->observacaoMovimentacao = $request->observacaoMovimentacao;
        $movimentacao->dataMovimentacao = now();
        $movimentacao->autenticacaoOperadorMovimentacao = $request->autenticacaoOperadorMovimentacao;
        $movimentacao->autenticacaoClienteMovimentacao = $request->autenticacaoClienteMovimentacao;
        $movimentacao->recibo_path = $request->recibo_path;
        $movimentacao->save();

        // Atualizar o estoque do material
        // $material = Material::find($request->idMaterial);

        // if ($request->tipoMovimentacao === 'ENTRADA') {
        //     $material->quantidadeMaterial += $request->quantidadeMovimentacao;
        // } else { // SAIDA
        //     $material->quantidadeMaterial -= $request->quantidadeMovimentacao;
        // }

        // $material->save();

        return redirect()->route('movimentacao.index')->with('success', 'Movimentação cadastrada, para concluir movimentação favor assinar!');

    }

    public function autenticarCliente($id, Request $request)
    {
        $movimentacao = Movimentacao::findOrFail($id);

        // Aqui você faz a validação/autenticação do cliente
        // Exemplo: checar senha, token, etc.

        // Se autenticado, atualiza status
        $movimentacao->statusMovimentacao = 'CONCLUIDA';
        $movimentacao->autenticacaoClienteMovimentacao = $request->autenticacaoClienteMovimentacao;
        $movimentacao->save();

        // Se for saída, atualiza o estoque
        if ($movimentacao->tipoMovimentacao === 'SAIDA') {
            $material = Material::find($movimentacao->idMaterial);
            $material->quantidade -= $movimentacao->quantidadeMovimentacao;
            $material->save();
        }
        return redirect()->route('movimentacao.index')->with('success', 'Movimentação concluída após autenticação do usuário!');
    }

    public function cadastrarMovimentacao()
    {
        $materiais = Material::where('statusMaterial', 'ATIVO')->get();
        $usuarios = Usuario::where('statusUsuario', 'ATIVO')->get();
        
        return view('movimentacao.cadastrar', compact('materiais', 'usuarios'));
    }

    public function index(Request $request)
    {
        $usuarios = Usuario::all();
        $query = Movimentacao::query();

        if ($request->filled('dataInicio')) {
            $query->whereDate('dataMovimentacao', '>=', $request->dataInicio);
        }
        if ($request->filled('dataFim')) {
            $query->whereDate('dataMovimentacao', '<=', $request->dataFim);
        }
        if ($request->filled('tipoMovimentacao')) {
            $query->where('tipoMovimentacao', $request->tipoMovimentacao);
        }
        if ($request->filled('status')) {
            $query->where('statusMovimentacao', $request->status);
        }
        if ($request->filled('operador')) {
            $query->where('idUsuario', $request->operador);
        }
        if ($request->filled('usuario')) {
            $query->where('idUsuarioRetirada', $request->usuario);
        }
        if ($request->filled('busca')) {
            $query->where(function($q) use ($request) {
                $q->whereHas('material', function($mq) use ($request) {
                    $mq->where('nomeMaterial', 'like', '%'.$request->busca.'%');
                });
                $q->orWhere('observacaoMovimentacao', 'like', '%'.$request->busca.'%');
            });
        }

        $movimentacoes = $query->get();

        // Cards dinâmicos: usam apenas os dados filtrados
        $totalMovimentacoes = $movimentacoes->count();
        $movimentacaoEntrada = $movimentacoes->where('tipoMovimentacao', 'ENTRADA')->count();
        $movimentacaoSaida = $movimentacoes->where('tipoMovimentacao', 'SAIDA')->count();
        $movimentacoesPendentes = $movimentacoes->where('statusMovimentacao', 'PENDENTE')->count();

        return view('movimentacao.index', compact(
            'usuarios',
            'movimentacoes',
            'totalMovimentacoes',
            'movimentacaoEntrada',
            'movimentacaoSaida',
            'movimentacoesPendentes'
        ));
    }

    public function buscarMovimentacao($id) {

        $movimentacao = Movimentacao::find($id);
        if(!$movimentacao) {
            return redirect()->route('movimentacao.index')->with('error', 'Movimentação não encontrada');
        }
        $materiais = Material::where('statusMaterial', 'ATIVO')->get();
        $usuarios = Usuario::where('statusUsuario', 'ATIVO')->get();
        return view('movimentacao.alterar', compact('movimentacao', 'materiais', 'usuarios'));
    }

        // GET: exibe o formulário de alteração
        public function alterarMovimentacao($id) {
            $movimentacao = Movimentacao::findOrFail($id);
            $materiais = Material::where('statusMaterial', 'ATIVO')->get();
            $usuarios = Usuario::where('statusUsuario', 'ATIVO')->get();
            return view('movimentacao.alterar', compact('movimentacao', 'materiais', 'usuarios'));
        }

        // POST: salva a alteração
        public function alterarMovimentacaoPost(Request $request, $id) {
            $request->validate([
                'idMaterial' => 'required|integer|exists:materiais,idMaterial',
                'idUsuarioRetirada' => 'required|integer|exists:usuarios,idUsuario',
                'tipoMovimentacao' => 'required|in:ENTRADA,SAIDA',
                'quantidadeMovimentacao' => 'required|integer|min:1',
                'observacaoMovimentacao' => 'nullable|string|max:65535'
            ], [
                'idMaterial.required' => 'Material é obrigatório',
                'idUsuarioRetirada.required' => 'Usuário é obrigatório',
                'tipoMovimentacao.required' => 'Tipo de movimentação é obrigatório',
                'quantidadeMovimentacao.required' => 'Quantidade é obrigatória',
                'quantidadeMovimentacao.min' => 'Quantidade deve ser maior que zero'
            ]);

            $movimentacao = Movimentacao::findOrFail($id);
            $movimentacao->idMaterial = $request->idMaterial;
            $movimentacao->idUsuarioRetirada = $request->idUsuarioRetirada;
            $movimentacao->tipoMovimentacao = $request->tipoMovimentacao;
            $movimentacao->quantidadeMovimentacao = $request->quantidadeMovimentacao;
            $movimentacao->observacaoMovimentacao = $request->observacaoMovimentacao;
            $movimentacao->save();

            return redirect()->route('movimentacao.index')->with('success', 'Movimentação alterada com sucesso!');
        }

    public function assinarMovimentacao($id)
    {
        $movimentacao = Movimentacao::findOrFail($id);
        // Aqui você pode exibir o formulário de assinatura/autenticação do cliente
        return view('movimentacao.assinar', compact('movimentacao'));
    }

    public function assinarMovimentacaoPost($id, Request $request)
    {
        $request->validate([
        'senhaCliente' => 'required|string',
        'senhaOperador' => 'required|string',
        ]);


        $movimentacao = Movimentacao::findOrFail($id);
        $cliente = Usuario::find($movimentacao->idUsuarioRetirada); // Considerando o usuário de retirada como cliente
        $operador = Usuario::find($movimentacao->idUsuario);


        // Validação das senhas (usando hash)
        $erros = [];
        if (!$cliente || !\Hash::check($request->senhaCliente, $cliente->senhaUsuario)) {
            $erros['senhaCliente'] = 'Senha do usuário incorreta';
        }
        if (!$operador || !\Hash::check($request->senhaOperador, $operador->senhaUsuario)) {
            $erros['senhaOperador'] = 'Senha do administrador incorreta';
        }
        if (!empty($erros)) {
            return redirect()->route('movimentacao.index')
                ->withErrors($erros)
                ->withInput()
                ->with('assinar_modal_id', $id);
        }

        // Registrar apenas que foi autenticado (não salve a senha!)
        $movimentacao->autenticacaoClienteMovimentacao = 'AUTENTICADO';
        $movimentacao->autenticacaoOperadorMovimentacao = 'AUTENTICADO';
        $movimentacao->statusMovimentacao = 'CONCLUIDA';
        $movimentacao->save();

        $material = Material::find($movimentacao->idMaterial);
            if ($movimentacao->tipoMovimentacao === 'ENTRADA') {
                $material->quantidadeMaterial += $movimentacao->quantidadeMovimentacao;
            } else {
                $material->quantidadeMaterial -= $movimentacao->quantidadeMovimentacao;
            }
            $material->save();

        // Gerar e salvar recibo PDF automaticamente
        $movimentacao->load(['material.categoria', 'usuario', 'usuarioRetirada']);
        $pdf = Pdf::loadView('movimentacao.recibo', compact('movimentacao'))->setPaper('a4', 'portrait');
        $nomeArquivo = 'recibo_movimentacao_' . $movimentacao->idMovimentacao . '_' . now()->format('Ymd_His') . '.pdf';
        $caminho = 'recibos/' . $nomeArquivo;
        \Storage::disk('public')->put($caminho, $pdf->output());
        $movimentacao->recibo_path = $caminho;
        $movimentacao->save();

        return redirect()->route('movimentacao.index')->with('success', 'Movimentação assinada e concluída! Recibo gerado com sucesso.');
    }

    public function gerarRecibo($id)
    {
        $movimentacao = Movimentacao::with(['material.categoria', 'usuario', 'usuarioRetirada'])->findOrFail($id);

        $pdf = Pdf::loadView('movimentacao.recibo', compact('movimentacao'))->setPaper('a4', 'portrait');
        $nomeArquivo = 'recibo_movimentacao_' . str_pad($movimentacao->idMovimentacao, 6, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($nomeArquivo)
                   ->withHeaders([
                       'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                       'Pragma'        => 'no-cache',
                       'Expires'       => '0',
                   ]);
    }

    public function destroy($id) {
        $Movimentacao = Movimentacao::find($id);
            if (!$Movimentacao) {
                return redirect()->route('movimentacao.index')->with('error', 'Movimentação não encontrada');
            }
        $Movimentacao->delete();
        return redirect()->route('movimentacao.index')->with('success', 'Movimentação excluída com sucesso!');
    }

}

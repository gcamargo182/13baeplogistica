<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function salvarCliente(Request $request)
    {
        $cliente->senhaCliente = bcrypt($request->senhaCliente);
        // ...validação dos dados...

        $cliente = new \App\Models\Cliente();
        $cliente->nomeCliente = $request->nomeCliente;
        // ...outros campos...
        $cliente->senhaCliente = bcrypt($request->senhaCliente); // Aqui está correto!
        $cliente->save();

        // ...redirect ou resposta...
    }

    public function atualizarCliente(Request $request, $id)
    {
        $cliente->senhaCliente = bcrypt($request->senhaCliente);
        $cliente = \App\Models\Cliente::findOrFail($id);
        // ...outros campos...
        if ($request->filled('senhaCliente')) {
            $cliente->senhaCliente = bcrypt($request->senhaCliente);
        }
        $cliente->save();
    }
}
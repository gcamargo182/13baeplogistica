<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UsuariosController extends Controller
{
    public function index()
    {   
        $usuarios = Usuario::all();
        // var_dump($usuarios);
        return view('usuarios.index',
                compact('usuarios'));
    }

    public function salvarUsuarios(Request $request)
    {
        $request->validate([
            'nomeUsuario'          => 'required|string|max:255',
            'cpfUsuario'           => 'required|string|size:11|unique:usuarios,cpfUsuario',
            'reUsuario'            => 'nullable|string|max:20',
            'postograduacaoUsuario'=> 'required|string|max:255',
            'unidadeUsuario'       => 'required|string|max:255',
            'emailUsuario'         => 'required|email|unique:usuarios,emailUsuario',
            'perfilUsuario'        => 'required|in:ADMIN,USER',
            'senhaUsuario'         => 'required|string|min:6',
        ], [
            'nomeUsuario.required'           => 'Nome é obrigatório.',
            'cpfUsuario.required'            => 'CPF é obrigatório.',
            'cpfUsuario.size'                => 'CPF deve ter exatamente 11 dígitos.',
            'cpfUsuario.unique'              => 'Este CPF já está cadastrado no sistema.',
            'postograduacaoUsuario.required' => 'Posto/Graduação é obrigatório.',
            'unidadeUsuario.required'        => 'Unidade é obrigatória.',
            'emailUsuario.required'          => 'E-mail é obrigatório.',
            'emailUsuario.email'             => 'Informe um e-mail válido.',
            'emailUsuario.unique'            => 'Este e-mail já está cadastrado no sistema.',
            'perfilUsuario.required'         => 'Selecione um perfil.',
            'perfilUsuario.in'               => 'Perfil inválido.',
            'senhaUsuario.required'          => 'Senha é obrigatória.',
            'senhaUsuario.min'               => 'Senha deve ter no mínimo 6 caracteres.',
        ]);

        $usuarios = new Usuario();
        $usuarios->nomeUsuario           = $request->nomeUsuario;
        $usuarios->cpfUsuario            = $request->cpfUsuario;
        $usuarios->reUsuario             = $request->reUsuario;
        $usuarios->postograduacaoUsuario = $request->postograduacaoUsuario;
        $usuarios->unidadeUsuario        = $request->unidadeUsuario;
        $usuarios->emailUsuario          = $request->emailUsuario;
        $usuarios->perfilUsuario         = $request->perfilUsuario;
        $usuarios->statusUsuario         = 'ATIVO';
        $usuarios->senhaUsuario          = bcrypt($request->senhaUsuario);
        $usuarios->save();

        return redirect()->route('login')->with('success', 'Usuário cadastrado com sucesso! Faça login para continuar.');
    }
    public function buscarUsuarios($id){
        
        $usuarios = Usuario::find($id);
        
        if(!$usuarios)
            echo "Usuário não encontrado";

        return view('usuarios.alterar', compact('usuarios'));

    }

    public function alterarUsuarios(Request $req){
        //validate
        $usuarios = Usuario::find($req->input('id'));
        $usuarios->update($req->all());

        return redirect()->route('usuarios.index');

        /*
        $clientes = clientess::find($req->input('id'));
        $clientes->marca = $req->input('marca');
        $clientes->modelo = $req->input('modelo');
        $clientes->cor = $req->input('cor');
        $clientes->ano_fabricacao = $req->input('ano_fabricacao');
        $clientes->save();

        */
    }

    public function deletarUsuarios(Request $req){
        
        $usuarios = Usuario::find($req->input('id'));
        if(!$usuarios){
            return false;
        }

        $usuarios->delete($req->id);

        return redirect()->route('usuarios.index');
    }

    public function login(Request $request)
    {
        // DEBUG: Log que chegou no método
        \Log::info('=== INÍCIO LOGIN ===');
        \Log::info('CPF recebido: ' . $request->cpf . ' (tamanho: ' . strlen($request->cpf) . ')');
        \Log::info('Senha recebida: [OCULTA] (tamanho: ' . strlen($request->password) . ')');
        
        // Validar os dados do formulário
        try {
            $request->validate([
                'cpf' => 'required|string|size:11',
                'password' => 'required|string|min:6'
            ], [
                'cpf.required' => 'CPF é obrigatório',
                'cpf.size' => 'CPF deve ter 11 dígitos',
                'password.required' => 'Senha é obrigatória',
                'password.min' => 'Senha deve ter pelo menos 6 caracteres'
            ]);
            \Log::info('✅ Validação passou');
        } catch (\Exception $e) {
            \Log::info('❌ Erro na validação: ' . $e->getMessage());
            throw $e;
        }

        // Buscar usuário pelo CPF
        $usuario = Usuario::where('cpfUsuario', $request->cpf)
                         ->where('statusUsuario', 'ATIVO')
                         ->first();
        
        \Log::info('Usuário encontrado: ' . ($usuario ? 'SIM (' . $usuario->nomeUsuario . ')' : 'NÃO'));

        // Verificar se usuário existe e senha está correta
        if ($usuario) {
            \Log::info('Testando senha...');
            $senha_correta = Hash::check($request->password, $usuario->senhaUsuario);
            \Log::info('Senha correta: ' . ($senha_correta ? 'SIM' : 'NÃO'));
            
            if ($senha_correta) {
                \Log::info('✅ LOGIN SUCESSO - Criando sessão');
                
                // Criar sessão do usuário
                Session::put('usuario_logado', [
                    'id' => $usuario->idUsuario,
                    'nome' => $usuario->nomeUsuario,
                    'cpf' => $usuario->cpfUsuario,
                    'perfil' => $usuario->perfilUsuario,
                    'posto' => $usuario->postograduacaoUsuario,
                    'unidade' => $usuario->unidadeUsuario
                ]);

                \Log::info('✅ Redirecionando para dashboard');
                // Redirecionar para dashboard ou página inicial
                return redirect()->route('dashboard')->with('success', 'Login realizado com sucesso!');
            }
        }
        
        // Login falhou
        \Log::info('❌ LOGIN FALHOU - Voltando para formulário');
        return back()->withErrors([
            'login' => 'CPF ou senha incorretos.'
        ])->withInput($request->only('cpf'));
        
        \Log::info('=== FIM LOGIN ===');
    }

    public function logout()
    {
        // Limpar sessão
        Session::forget('usuario_logado');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Logout realizado com sucesso!');
    }
}
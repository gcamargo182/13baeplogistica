<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Dados de teste (substitua pela senha que você usou no cadastro)
$cpf_teste = '40532757840';
$senha_teste = '123456@789'; // Senha real

echo "=== TESTE DE LOGIN ===\n";
echo "CPF testado: $cpf_teste\n";
echo "Comprimento do CPF: " . strlen($cpf_teste) . "\n";

// Buscar usuário
$usuario = \App\Models\Usuario::where('cpfUsuario', $cpf_teste)
                              ->where('statusUsuario', 'ATIVO')
                              ->first();

if ($usuario) {
    echo "✅ Usuário encontrado: " . $usuario->nomeUsuario . "\n";
    echo "Status: " . $usuario->statusUsuario . "\n";
    
    // Teste da senha (você precisa colocar a senha real aqui 123456@789)
    if (password_verify($senha_teste, $usuario->senhaUsuario)) {
        echo "✅ Senha correta!\n";
    } else {
        echo "❌ Senha incorreta!\n";
    }
} else {
    echo "❌ Usuário não encontrado com CPF: $cpf_teste e Status: ATIVO\n";
    
    // Verificar se existe com outro status
    $usuario_qualquer = \App\Models\Usuario::where('cpfUsuario', $cpf_teste)->first();
    if ($usuario_qualquer) {
        echo "⚠️  Usuário existe mas com status: " . $usuario_qualquer->statusUsuario . "\n";
    }
}

echo "=====================\n";
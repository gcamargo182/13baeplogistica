<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Simular dados do formulário
$dados_form = [
    'cpf' => '40532757840',
    'password' => '123456@789'
];

echo "=== SIMULAÇÃO DO FORMULÁRIO ===\n";
echo "CPF enviado: '{$dados_form['cpf']}'\n";
echo "Comprimento CPF: " . strlen($dados_form['cpf']) . "\n";
echo "Senha enviada: '{$dados_form['password']}'\n";
echo "Comprimento senha: " . strlen($dados_form['password']) . "\n";

// Testar validações
$validacoes = [
    'cpf_required' => !empty($dados_form['cpf']),
    'cpf_size_11' => strlen($dados_form['cpf']) == 11,
    'password_required' => !empty($dados_form['password']),
    'password_min_6' => strlen($dados_form['password']) >= 6
];

echo "\n--- VALIDAÇÕES ---\n";
foreach ($validacoes as $regra => $passou) {
    echo "$regra: " . ($passou ? "✅ PASSOU" : "❌ FALHOU") . "\n";
}

if (all_validations_pass($validacoes)) {
    echo "\n✅ Todas validações passaram - chegaria no código de login\n";
    
    // Testar o código real de login
    $usuario = \App\Models\Usuario::where('cpfUsuario', $dados_form['cpf'])
                                  ->where('statusUsuario', 'ATIVO')
                                  ->first();
    
    if ($usuario && \Illuminate\Support\Facades\Hash::check($dados_form['password'], $usuario->senhaUsuario)) {
        echo "✅ LOGIN DEVERIA FUNCIONAR!\n";
    } else {
        echo "❌ Problema no login\n";
    }
} else {
    echo "\n❌ Validação falhou - não chegaria no código de login\n";
}

echo "==============================\n";

function all_validations_pass($validacoes) {
    return !in_array(false, $validacoes);
}
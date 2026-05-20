<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$usuario = \App\Models\Usuario::first();

echo "=== TESTE DE HASH ===\n";
echo "Hash armazenado: " . substr($usuario->senhaUsuario, 0, 30) . "...\n";

// Teste com diferentes senhas comuns
$senhas_teste = ['123456', 'password', 'admin', 'guilherme', '123456789', 'senha123'];

foreach ($senhas_teste as $senha) {
    echo "\n--- Testando senha: '$senha' ---\n";
    
    // Teste com Hash::check (Laravel)
    $hash_check = \Illuminate\Support\Facades\Hash::check($senha, $usuario->senhaUsuario);
    echo "Hash::check(): " . ($hash_check ? "✅ CORRETA" : "❌ Incorreta") . "\n";
    
    // Teste com password_verify (PHP nativo)
    $password_verify = password_verify($senha, $usuario->senhaUsuario);
    echo "password_verify(): " . ($password_verify ? "✅ CORRETA" : "❌ Incorreta") . "\n";
}

echo "\n=================\n";
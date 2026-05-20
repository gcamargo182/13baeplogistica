<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$usuario = \App\Models\Usuario::first();
$nova_senha = '123456@789'; // Nova senha

echo "=== RESETANDO SENHA ===\n";
echo "Usuário: " . $usuario->nomeUsuario . "\n";
echo "Nova senha: $nova_senha\n";

// Atualizar com nova senha
$usuario->senhaUsuario = bcrypt($nova_senha);
$usuario->save();

echo "✅ Senha atualizada com sucesso!\n";

// Testar imediatamente
$teste = \Illuminate\Support\Facades\Hash::check($nova_senha, $usuario->senhaUsuario);
echo "Teste Hash::check(): " . ($teste ? "✅ FUNCIONANDO" : "❌ ERRO") . "\n";

echo "====================\n";
echo "Agora você pode fazer login com:\n";
echo "CPF: 40532757840\n";
echo "Senha: $nova_senha\n";
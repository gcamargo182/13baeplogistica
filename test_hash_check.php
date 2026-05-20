<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$usuario = \App\Models\Usuario::first();
$senha_teste = '123456@789';

echo "=== TESTE HASH::CHECK ===\n";
echo "Testando senha: $senha_teste\n";

$resultado = \Illuminate\Support\Facades\Hash::check($senha_teste, $usuario->senhaUsuario);
echo "Hash::check(): " . ($resultado ? "✅ FUNCIONA!" : "❌ ERRO") . "\n";

echo "=======================\n";
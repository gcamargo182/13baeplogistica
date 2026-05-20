<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$usuario = \App\Models\Usuario::first();

if ($usuario) {
    echo "=== DADOS DO USUÁRIO ===\n";
    echo "ID: " . $usuario->idUsuario . "\n";
    echo "Nome: " . $usuario->nomeUsuario . "\n";
    echo "CPF: " . $usuario->cpfUsuario . "\n";
    echo "Status: " . $usuario->statusUsuario . "\n";
    echo "Perfil: " . $usuario->perfilUsuario . "\n";
    echo "Senha (hash): " . substr($usuario->senhaUsuario, 0, 20) . "...\n";
    echo "========================\n";
} else {
    echo "Nenhum usuário encontrado\n";
}
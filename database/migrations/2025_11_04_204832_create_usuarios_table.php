<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('idUsuario');
            $table->string('nomeUsuario', 255);
            $table->string('cpfUsuario', 11)->unique();
            $table->string('reUsuario', 20)->nullable();
            $table->string('postograduacaoUsuario', 255);
            $table->string('unidadeUsuario', 255);
            $table->string('emailUsuario')->unique();
            $table->enum('perfilUsuario', ['ADMIN', 'USER'])->default('USER');
            $table->enum('statusUsuario', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->string('senhaUsuario');
            $table->timestamp('dataCadastroUsuario')->useCurrent();
            $table->timestamp('dataAtualizacaoUsuario')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
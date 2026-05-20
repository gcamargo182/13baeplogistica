<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_materiais', function (Blueprint $table) {
            $table->id('idCategoria');
            $table->unsignedBigInteger('idUsuario');
            $table->string('nomeCategoria', 255);
            $table->text('descricaoCategoria')->nullable();
            $table->enum('statusCategoria', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->timestamp('dataCadastroCategoria')->useCurrent();
            $table->timestamp('dataAtualizacaoCategoria')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categoria_materiais');
    }
};

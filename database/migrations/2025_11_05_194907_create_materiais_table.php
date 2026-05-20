<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiais', function (Blueprint $table) {
            $table->id('idMaterial');
            $table->string('nomeMaterial', 255);
            $table->text('descricaoMaterial')->nullable();
            $table->integer('quantidadeMaterial')->default(0);
            $table->unsignedBigInteger('idCategoriaMaterial');
            $table->unsignedBigInteger('idUsuario');
            $table->enum('statusMaterial', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->timestamp('dataCadastroMaterial')->useCurrent();
            $table->timestamp('dataAtualizacaoMaterial')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('idCategoriaMaterial')->references('idCategoria')->on('categoria_materiais')->onDelete('cascade');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            
            // === ÍNDICES PARA PERFORMANCE ===
            
            // Índices simples para filtros individuais
            $table->index('nomeMaterial', 'idx_materiais_nome');
            $table->index('quantidadeMaterial', 'idx_materiais_quantidade');
            $table->index('idCategoriaMaterial', 'idx_materiais_categoria');
            $table->index('statusMaterial', 'idx_materiais_status');
            $table->index('idUsuario', 'idx_materiais_usuario');
            $table->index('dataCadastroMaterial', 'idx_materiais_data_cadastro');
            
            // Índices compostos para filtros combinados (mais eficientes)
            $table->index(['statusMaterial', 'idCategoriaMaterial'], 'idx_materiais_status_categoria');
            $table->index(['idCategoriaMaterial', 'statusMaterial'], 'idx_materiais_categoria_status');
            $table->index(['quantidadeMaterial', 'statusMaterial'], 'idx_materiais_quantidade_status');
            $table->index(['dataCadastroMaterial', 'statusMaterial'], 'idx_materiais_data_status');
            
            // Índice para busca textual no nome
            $table->index(['nomeMaterial', 'statusMaterial'], 'idx_materiais_nome_status');
            $table->index(['quantidadeMaterial']);
            $table->index(['nomeMaterial']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiais');
    }
};

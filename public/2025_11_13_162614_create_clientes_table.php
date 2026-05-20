<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('idCliente');
            $table->string('nomeCliente', 255);
            $table->string('cpfCliente', 11)->unique();
            $table->string('reCliente', 20)->nullable();
            $table->string('postograduacaoCliente', 255);
            $table->string('unidadeCliente', 255);
            $table->string('emailCliente')->unique();
            $table->enum('statusCliente', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->string('senhaCliente');
            $table->timestamp('dataCadastroCliente')->useCurrent();
            $table->timestamp('dataAtualizacaoCliente')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};

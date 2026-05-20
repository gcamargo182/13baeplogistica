<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('movimentacoes', function (Blueprint $table) {
            $table->bigIncrements('idMovimentacao');
            $table->unsignedBigInteger('idMaterial');
            $table->unsignedBigInteger('idUsuario'); // ADMIN
            $table->unsignedBigInteger('idUsuarioRetirada'); // USER
            $table->enum('tipoMovimentacao', ['ENTRADA', 'SAIDA']);
            $table->enum('statusMovimentacao', ['PENDENTE', 'CONCLUIDA', 'CANCELADA']);
            $table->integer('quantidadeMovimentacao');
            $table->text('observacaoMovimentacao')->nullable();
            $table->timestamp('dataMovimentacao')->useCurrent();
            $table->string('autenticacaoOperadorMovimentacao')->nullable(); // hash da senha ou token do operador
            $table->string('autenticacaoClienteMovimentacao')->nullable();  // hash da senha ou token do cliente
            $table->string('recibo_path')->nullable(); // caminho/URL do PDF gerado
            $table->timestamp('dataCadastroMovimentacao')->useCurrent();
            $table->timestamp('dataAtualizacaoMovimentacao')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('idMaterial')->references('idMaterial')->on('materiais');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios');
            $table->foreign('idUsuarioRetirada')->references('idUsuario')->on('usuarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('movimentacoes');
    }
};

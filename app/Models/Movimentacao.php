<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimentacao extends Model
{
    protected $table = 'movimentacoes';
    protected $primaryKey = 'idMovimentacao';

    // Usar os timestamps customizados
    const CREATED_AT = 'dataCadastroMovimentacao';
    const UPDATED_AT = 'dataAtualizacaoMovimentacao';

    protected $fillable = [
        'idMaterial',
        'idUsuario',
        'idUsuarioRetirada',
        'tipoMovimentacao',
        'statusMovimentacao',
        'quantidademovimentacao',
        'observacaoMovimentacao',
        'dataMovimentacao',
        'autenticacaoOperadorMovimentacao',
        'autenticacaoClienteMovimentacao'
    ];


    // Relacionamento com usuário que criou o material
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    // Relacionamento com Material
    public function material()
    {
        return $this->belongsTo(Material::class, 'idMaterial', 'idMaterial');
    }

    // Relacionamento com usuário que realizou a retirada
    public function usuarioRetirada()
    {
        return $this->belongsTo(Usuario::class, 'idUsuarioRetirada', 'idUsuario');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';
    
    // Usar os timestamps customizados
    const CREATED_AT = 'dataCadastroUsuario';
    const UPDATED_AT = 'dataAtualizacaoUsuario';
    
    protected $fillable = [
        'nomeUsuario', 
        'cpfUsuario', 
        'reUsuario', 
        'postograduacaoUsuario', 
        'unidadeUsuario', 
        'emailUsuario', 
        'senhaUsuario', 
        'perfilUsuario',
        'statusUsuario'
    ];

    protected $hidden = [
        'senhaUsuario'
    ];

    // Relacionamento com categorias criadas pelo usuário
    public function categorias()
    {
        return $this->hasMany(Categoria::class, 'idUsuario', 'idUsuario');
    }
}

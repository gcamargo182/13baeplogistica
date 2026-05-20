<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria_materiais';
    protected $primaryKey = 'idCategoria';
    
    // Usar os timestamps customizados
    const CREATED_AT = 'dataCadastroCategoria';
    const UPDATED_AT = 'dataAtualizacaoCategoria';
    
    protected $fillable = [
        'idUsuario', 
        'nomeCategoria', 
        'descricaoCategoria', 
        'statusCategoria'
    ];

    // Converter campos de data para Carbon
    protected $casts = [
        'dataCadastroCategoria' => 'datetime',
        'dataAtualizacaoCategoria' => 'datetime',
    ];

    // Relacionamento com usuário que criou a categoria
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    // Relacionamento com materiais da categoria
    public function materiais()
    {
        return $this->hasMany(\App\Models\Material::class, 'idCategoriaMaterial', 'idCategoria');
    }

}
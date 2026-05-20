<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materiais';
    protected $primaryKey = 'idMaterial';
    
    // Usar os timestamps customizados
    const CREATED_AT = 'dataCadastroMaterial';
    const UPDATED_AT = 'dataAtualizacaoMaterial';
    
    protected $fillable = [
        'nomeMaterial',
        'descricaoMaterial',
        'quantidadeMaterial',
        'estoqueMinimo',
        'idCategoriaMaterial',
        'idUsuario',
        'statusMaterial'
    ];

    // Converter campos de data para Carbon
    protected $casts = [
        'dataCadastroMaterial' => 'datetime',
        'dataAtualizacaoMaterial' => 'datetime',
    ];

    // Relacionamento com categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'idCategoriaMaterial', 'idCategoria');
    }

    // Relacionamento com usuário que criou o material
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }
}

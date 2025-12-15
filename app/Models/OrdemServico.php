<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrdemServico extends Model
{
    use SoftDeletes;
    protected $table = 'ordem_servicos';

    protected $fillable = [
        'nome',
        'codigo_os',
        'tecnico_nome',
        'descricao',
        'status',
        'data_abertura',
        'data_conclusao',
        'solucao',
        'observacoes',
    ];

    protected static function booted() :void
    {
        static::creating(function (OrdemServico $ordem): void {
            // Pega o maior ID atual (inclui deletados com soft delete)
            $ultimoId = static::withTrashed()->max('id') ?? 0;

            $proximoNumero = $ultimoId + 1;
            $ordem->codigo_os = $proximoNumero;
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnotacaoSessao extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'anotacoes_sessao';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'paciente_id',
        'sessao_id',
        'conteudo',
    ];

    /**
     * Get the sessao of this anotacao.
     */
    public function sessao(): BelongsTo
    {
        return $this->belongsTo(Sessao::class, 'sessao_id', 'id');
    }

    /**
     * Get the paciente of this anotacao.
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'id');
    }
}

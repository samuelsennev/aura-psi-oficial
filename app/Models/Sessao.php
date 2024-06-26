<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sessao extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sessoes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'paciente_id',
        'titulo',
        'recorrencia',
        'dia_da_semana',
        'horario_inicio',
        'horario_termino',
        'data_formatada',
        'status',
    ];

    /**
     * Get the paciente of this sessao.
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'id');
    }

    /**
     * Get the presenças of the sessao.
     */
    public function presencas(): HasMany
    {
        return $this->hasMany(Frequencia::class, 'sessao_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Frequencia extends Model
{
    use HasFactory;

    protected $fillable = ['paciente_id', 'sessao_id', 'presente'];

    /**
     * Get the paciente that owns the Frequencia
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'id');
    }

    /**
     * Get the sessao that owns the Frequencia
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sessao(): BelongsTo
    {
        return $this->belongsTo(Sessao::class, 'sessao_id', 'id');
    }
}

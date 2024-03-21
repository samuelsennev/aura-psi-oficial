<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'data_nascimento',
        'cpf',
        'estado_civil',
        'cidade',
        'estado',
        'celular',
        'profissao',
        'nivel_escolaridade',
        'profile_photo_url'
    ];

    /**
     * Get the psicologo of this paciente.
    */
    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the anotações assigned to this paciente. (Comes from the psicólogo)
    */
    public function anotacoes(): HasMany
    {
        return $this->hasMany(Nota::class, 'paciente_id', 'id');
    }

    /**
     * Get the sessões assigned to this paciente. (Comes from the psicólogo)
    */
    public function sessoes(): HasMany
    {
        return $this->hasMany(Sessao::class, 'paciente_id', 'id');
    }
}

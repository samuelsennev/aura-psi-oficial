<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
        'email',
        'whatsapp',
        'profile_photo_url',
        'notificar_sessao',
        'notificar_pagamento'
    ];

    public function casts()
    {
        return [
            'notificar_sessao' => 'boolean',
            'notificar_pagamento' => 'boolean'
        ];
    }

    /**
     * Get the psicologo of this paciente.
    */
    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the sessões assigned to this paciente. (Comes from the psicólogo)
    */
    public function sessoes(): HasMany
    {
        return $this->hasMany(Sessao::class, 'paciente_id', 'id');
    }

    /**
     * Get the pagamentos assigned to this paciente. (Comes from the psicólogo)
    */
    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'paciente_id', 'id');
    }

    /**
     * Get the frequencias assigned to this paciente. (Comes from the psicólogo)
    */
    public function frequencias(): HasMany
    {
        return $this->hasMany(Frequencia::class, 'paciente_id', 'id');
    }

    /**
     * Get the automacoes assigned to this paciente. (Comes from the psicólogo)
    */
    public function automatizado(): HasOne
    {
        return $this->hasOne(Automacao::class, 'paciente_id', 'id');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}

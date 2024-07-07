<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'email',
        'data_nascimento',
        'celular',
        'cidade',
        'estado',
        'cpf',
        'crp',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
        'is_admin'
    ];

    /**
     * Get the pacientes this user is responsible of.
     */
    public function pacientes(): HasMany
    {
        return $this->hasMany(Paciente::class, 'user_id', 'id');
    }

    public function pacientes_automatizados(): HasManyThrough
    {
        // Relacionamento com a tabela de pacientes, depois, entre a tabela pacientes e a tabela pacientes_automatizados
        return $this->hasManyThrough(Automacao::class, Paciente::class, 'user_id', 'paciente_id', 'id', 'id');
    }

    public function getIsAdminAttribute(): bool
    {
        $admin = Admin::where('user_id', Auth::id())->first();
        return $admin !== null;
    }
}

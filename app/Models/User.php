<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    ];

    /**
     * Get the pacientes this user is responsible of.
     */
    public function pacientes(): HasMany
    {
        return $this->hasMany(Paciente::class, 'user_id', 'id');
    }

    /**
     * Get the histórico of this user's pacientes.
     */
    public function historicoPacientes(): HasMany
    {
        return $this->hasMany(HistoricoPaciente::class, 'user_id', 'id');
    }

    /**
     * Get the entradas of this user
     */
    public function entradasFinanceiras(): HasMany
    {
        return $this->hasMany(FinanceiroEntrada::class, 'user_id', 'id');
    }

    /**
     * Get the entradas of this user
     */
    public function saidasFinanceiras(): HasMany
    {
        return $this->hasMany(FinanceiroSaida::class, 'user_id', 'id');
    }

    /**
     * Get the compromissos of this user
     */
    public function compromissos(): HasMany
    {
        return $this->hasMany(Compromisso::class, 'user_id', 'id');
    }

    // /**
    //  * Get horarios livres
    //  */
    // public function horariosOcupados($data)
    // {
    //     $horarios_ocupados = [];
    //     $horarios_inicios_ocupados = $this->compromissos()->where('data_inicio', $data)->pluck('horario_inicio')->toArray();
    //     $horarios_terminos_ocupados = $this->compromissos()->where('data_inicio', $data)->pluck('horario_termino')->toArray();

    //     for ($i = 0; $i < count($horarios_inicios_ocupados); $i++) {
    //         array_push($horarios_ocupados, $horarios_inicios_ocupados[$i], $horarios_terminos_ocupados[$i]);
    //     }

    //     dd($horarios_ocupados);
    // }
}

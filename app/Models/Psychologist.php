<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Jetstream\HasProfilePhoto;

class Psychologist extends Model
{
    use HasFactory;
    use HasProfilePhoto;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'service_description',
        'approach',
        'address',
        'phone',
        'view_count',
    ];

    protected $approachMapping = [
        1 => 'Comportamental',
        2 => 'Psicanálise',
        3 => 'Cognitivo',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    // Função para formatar a abordagem
    public function approach_formatted()
    {
        if (array_key_exists($this->approach, $this->approachMapping)) {
            return $this->approachMapping[$this->approach];
        } else {
            return $this->approach;
        }
    }
}

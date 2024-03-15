<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceiroEntrada extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'titulo',
        'day',
        'month',
        'year',
        'valor',
        'status',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'date',
    ];

    /**
     * Get the psicólogo responsible for this entrada
     *
     * @return BelongsTo
     */
    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the date formatted
     *
     * @return string
     */
    public function fullDate() : string
    {
        $dataCompleta = $this->day . '/' . $this->month . '/' . $this->year;
        return $dataCompleta;
    }

    public function getDateAttribute()
    {
        return $this->fullDate();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceiroSaida extends Model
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
        'date',
        'valor',
        'status',
    ];

    /**
     * Get the psicólogo responsible for this saída
     *
     * @return BelongsTo
     */
    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

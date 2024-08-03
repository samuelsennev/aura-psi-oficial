<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TranscriptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'audio_path',
        'receive_at',
        'transcription_name',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($transcriptionRequest) {
            // Remove the audio file
            $audioPath = str_replace('/public/', '', $transcriptionRequest->audio_path);
            Storage::disk('public')->delete($audioPath);
        });
    }
}

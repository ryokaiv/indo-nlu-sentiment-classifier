<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SentimentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'text_input',
        'label',
        'confidence_score',
    ];

    /**
     * Relasi ke model User (Many-to-One)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
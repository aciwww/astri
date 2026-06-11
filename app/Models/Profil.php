<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profil extends Model
{
   protected $fillable = [
    'user_id',
    'username',
    'photo_profiele',
    'professional_vision',
    'short_bio',
    'mission',
    'location',
    'date_of_birth',
    'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
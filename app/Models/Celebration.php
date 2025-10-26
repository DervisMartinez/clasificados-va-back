<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Celebration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'image',
        'expires_at',
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

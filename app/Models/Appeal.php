<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appeal extends Model
{
    use HasFactory;

    protected $fillable =
    [
        'clasificado_id',
        'user_id',
        'reason',
        'status',
        'title',
        'description',
        'social_links',
    ];

    public function clasificado()
    {
        return $this->belongsTo(Clasificado::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

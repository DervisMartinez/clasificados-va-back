<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClasificadoPhoto extends Model
{
    use HasFactory;

    protected $appends = ['url'];
    
    protected $fillable = [
        'clasificado_id',
        'path',
        'is_main',
    ];

    public function clasificado()
    {
        return $this->belongsTo(Clasificado::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}

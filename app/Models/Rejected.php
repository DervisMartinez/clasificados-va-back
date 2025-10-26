<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rejected extends Model
{
    use HasFactory;

    protected $fillable = [
        'clasificado_id',
        'rejection_reason',
    ];

     protected $hidden = [
        'pivot',
        'created_at',
        'updated_at',
        'id',
        'clasificado_id',
    ];

    public function clasificado()
    {
        return $this->belongsTo(Clasificado::class);
    }

}

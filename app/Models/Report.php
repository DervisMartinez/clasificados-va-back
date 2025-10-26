<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;
    protected $fillable = ['user_id',
     'clasificado_id',
      'reason',
      'status'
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

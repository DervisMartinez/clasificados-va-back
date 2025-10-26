<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'limit_words',
        'number_of_ads',
        'duration',
        'is_active',
        'features'
    ];

     protected $hidden = [
        'created_at',
        'updated_at',
        'is_active',
    ];

    public function clasificados()
    {
        return $this->hasMany(Clasificado::class, 'plan', 'id');
    }

    public function getDurationAttribute($value)
    {
        return $value;
    }



    protected $casts = [
        'is_active' => 'boolean',
        'features' => 'array',
    ];


    public function setIsActiveAttribute($value)
    {
        if ($value) { // Si se intenta activar
            $activeCount = self::where('is_active', true)->count();
            if ($activeCount >= 3) {
                throw new \InvalidArgumentException('Solo pueden existir 3 planes activos.');
            }
        }

        $this->attributes['is_active'] = $value;
    }


}

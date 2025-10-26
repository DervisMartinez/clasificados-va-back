<?php

namespace App\Models;

use Illuminate\Support\Str;
use libphonenumber\PhoneNumberUtil;
use Filament\Forms\Components\Hidden;
use libphonenumber\PhoneNumberFormat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Clasificado extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'duration',
        'plan_id',
        'phone',
        'social_links',
        'date_start',
        'date_end',
        'state',
        'waiting_for_payment',
        'slug',
        'ubication',
    ];

    //id, title, description, categories, duration, plan, date_start, date_end, state,
    //rejected (motivo de rechazo si aplica)


    protected $hidden = [
        'pivot',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'social_links' => 'array',
        'date_start' => 'date',
        'date_end' => 'date',
        'waiting_for_payment' => 'boolean',
    ];


    protected $with = ['categories'];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Relacion con rejected
    public function rejected()
    {
        return $this->hasOne(Rejected::class, 'clasificado_id');
    }

    // Relación con Appeal
    public function appeal()
    {
        return $this->hasOne(Appeal::class, 'clasificado_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Relación con ClasificadoPhoto
    public function photos()
    {
        return $this->hasMany(ClasificadoPhoto::class);
    }

    public function mainPhoto()
    {
        return $this->hasOne(ClasificadoPhoto::class)->where('is_main', true);
    }


    //Categorias
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_clasificado', 'clasificado_id', 'category_id');
    }

    public function getCategoriesListAttribute(): string
    {
        $categories = $this->categories()->pluck('name');

        return $categories->isNotEmpty()
            ? $categories->implode(', ')
            : 'ninguna categoría';
    }



    protected static function booted()
    {
        static::updating(function ($clasificado) {
            if (
                $clasificado->isDirty('state') &&
                $clasificado->state === 'approved' &&
                is_null($clasificado->date_start)
            ) {
                $clasificado->date_start = now();
                $clasificado->date_end = now()->addDays($clasificado->duration);
            }
        });

        static::created(function ($clasificado) {
            $clasificado->slug = Str::slug($clasificado->title . '-' . $clasificado->id);
            $clasificado->saveQuietly();
        });

        static::updating(function ($clasificado) {
            if ($clasificado->isDirty('title')) {
                $clasificado->slug = Str::slug($clasificado->title . '-' . $clasificado->id);
            }
        });
    }

    /*
     Mutator para guardar el teléfono siempre en formato E.164 (+584141234567)
    */
    public function setPhoneAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['phone'] = null;
            return;
        }

        try {
            $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($value, 'VE');
            $this->attributes['phone'] = $phoneUtil->format($numberProto, \libphonenumber\PhoneNumberFormat::E164);
        } catch (\Exception $e) {
            $this->attributes['phone'] = null;
        }
    }

    public function getPhoneAttribute($value)
    {
        if (empty($value)) return null;

        try {
            $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($value, null);
            return $phoneUtil->format($numberProto, \libphonenumber\PhoneNumberFormat::INTERNATIONAL);
        } catch (\Exception $e) {
            return $value;
        }
    }



    public function getPhoneCountryAttribute()
    {
        if (empty($this->attributes['phone'])) {
            return null;
        }

        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            $numberProto = $phoneUtil->parse($this->attributes['phone'], null);
            return $phoneUtil->getRegionCodeForNumber($numberProto); // Ej: "VE", "US", "MX"
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }


}

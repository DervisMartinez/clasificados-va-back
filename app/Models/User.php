<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomResetPassword;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'document',
        'document_type',
        'social_links',
        'birth_date',
        'gender',
        'ubication',
        'receive_newsletter',
        'accept_terms',
        'limit_free_clasificados',
        'last_free_reset',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'social_links' => 'array',
        'ubication' => 'array',
        'receive_newsletter' => 'boolean',
        'accept_terms' => 'boolean',
        'limit_free_clasificados' => 'integer',
        'last_free_reset' => 'date',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    /*
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date'
        ];
    } */

    public function clasificados()
    {
        return $this->hasMany(Clasificado::class);
    }

    public function celebrations()
    {
        return $this->hasMany(Celebration::class);
    }

    public function canCreateFreeClasificado(): bool
    {
        // Si no tiene más límite, retorna false
        return $this->limit_free_clasificados > 0;
    }

    public function decrementFreeClasificado(): void
    {
        if ($this->limit_free_clasificados > 0) {
            $this->decrement('limit_free_clasificados');
        }
    }

    public function resetFreeClasificados(): void
    {
        $this->update([
            'limit_free_clasificados' => 3,
            'last_free_reset' => now(),
        ]);
    }


    /*
     Mutator para guardar el teléfono siempre en formato E.164 (+584141234567)
    */
    public function setPhoneNumberAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['phone_number'] = null;
            return;
        }

        try {
            $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($value, 'VE'); // Default a Venezuela
            $this->attributes['phone_number'] = $phoneUtil->format($numberProto, \libphonenumber\PhoneNumberFormat::E164);
        } catch (\Exception $e) {
            $this->attributes['phone_number'] = null; // En vez de lanzar excepción
        }
    }

    /*

     Accessor para devolver el teléfono en formato internacional legible

    */
    public function getPhoneNumberAttribute($value)
    {
        if (empty($value)) return null;

        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            $numberProto = $phoneUtil->parse($value, null);
            return $phoneUtil->format($numberProto, PhoneNumberFormat::INTERNATIONAL);
        } catch (\Exception $e) {
            return null; // en vez de devolver el valor crudo
        }
    }


    public function getPhoneCountryAttribute()
    {
        if (empty($this->attributes['phone_number'])) {
            return null;
        }

        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            $numberProto = $phoneUtil->parse($this->attributes['phone_number'], null);
            return $phoneUtil->getRegionCodeForNumber($numberProto);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }


    public function banRecord()
    {
        return $this->hasOne(BannedUser::class);
    }

    public function isBanned(): bool
    {
        return $this->banRecord && $this->banRecord->isActive();
    }
}

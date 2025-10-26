<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\Cast;

class BannedUser extends Model
{
    protected $fillable = ['user_id', 'reason', 'banned_until'];

    protected $casts = [
        'banned_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return is_null($this->banned_until) || $this->banned_until->isFuture();
    }
}

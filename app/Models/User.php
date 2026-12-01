<?php

namespace App\Models;

use App\Models\Order;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'email',
    'no_hp',
    'foto_profile',
    'address',
    'password',
    'role',
    'status',
])]
class User extends Authenticatable
{
public function reviews()
{
    return $this->hasMany(ProductReview::class);
}

    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi User dengan Order
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
public function addresses()
{
    return $this->hasMany(UserAddress::class)->orderByDesc('is_primary')->latest();
}
    }
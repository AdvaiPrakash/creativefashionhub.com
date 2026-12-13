<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'avatar',
        'google_id',
        'password',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class)->orderByDesc('is_default')->latest();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function firstName(): string
    {
        if (!empty($this->first_name)) {
            return $this->first_name;
        }

        $parts = preg_split('/\s+/', trim((string) $this->name));
        return $parts[0] ?: 'User';
    }

    public function initials(): string
    {
        $first = trim((string) ($this->first_name ?: $this->firstName()));
        $last = trim((string) $this->last_name);

        if ($last === '' && str_contains((string) $this->name, ' ')) {
            $parts = preg_split('/\s+/', trim((string) $this->name));
            $last = end($parts) ?: '';
        }

        $i1 = mb_strtoupper(mb_substr($first, 0, 1));
        $i2 = $last !== '' ? mb_strtoupper(mb_substr($last, 0, 1)) : '';

        return $i1 . $i2 ?: 'U';
    }
}

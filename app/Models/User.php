<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'ic_number',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'ic_image',
        'license_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** A customer can only book once all identity details and both documents are in */
    public function hasCompleteProfile(): bool
    {
        foreach (['name', 'phone', 'ic_number', 'address', 'emergency_contact_name', 'emergency_contact_phone', 'ic_image', 'license_image'] as $field) {
            if (blank($this->{$field})) {
                return false;
            }
        }

        return true;
    }
}
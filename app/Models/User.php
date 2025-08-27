<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasUuids;

    // Enum definitions
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';
    
    const TYPE_INDIVIDUAL = 'individual';
    const TYPE_CORPORATE = 'corporate';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'companyname',
        'name',
        'lastname',
        'taxoffice',
        'taxnumber',
        'type',
        'email',
        'password',
        'phone',
        'role',
        'discount_rate',
        'profile_pic',
        'verification_token',
        'is_verified',
        'verified_at',
        'password_token',
        'password_token_expiration_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'hashed_refresh_token',
        'verification_token',
        'password_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected $casts = [
        'profile_pic' => 'json',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'password_token_expiration_date' => 'datetime',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'discount_rate' => 'float',
    ];

    /**
     * Get the user's addresses.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get the user's orders.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the user's favorites.
     */
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Check if user has admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }


    /**
     * Check if user is corporate type.
     */
    public function isCorporate(): bool
    {
        return $this->type === self::TYPE_CORPORATE;
    }

    /**
     * Get full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return $this->name . ' ' . $this->lastname;
    }

    /**
     * Set password attribute with hashing.
     */
    public function setPasswordAttribute($value)
    {
        if ($value && !$this->isPasswordHashed($value)) {
            $this->attributes['password'] = Hash::make($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }

    /**
     * Check if password is already hashed.
     */
    private function isPasswordHashed(string $password): bool
    {
        return preg_match('/^\$2[ayb]\$.{56}$/', $password);
    }

    /**
     * Compare password with hash.
     */
    public function comparePassword(string $candidatePassword): bool
    {
        return Hash::check($candidatePassword, $this->password);
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $roleName): bool
    {
        return $this->role === $roleName;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Check if user is admin and verified
     */
    public function isVerifiedAdmin(): bool
    {
        return $this->isAdmin() && $this->is_verified;
    }

    /**
     * Check if user is customer and verified
     */
    public function isVerifiedCustomer(): bool
    {
        return $this->hasRole('user') && $this->is_verified;
    }

    /**
     * Get user's dashboard route based on role
     */
    public function getDashboardRoute(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        } elseif ($this->hasRole('user')) {
            return 'customer.dashboard';
        }
        
        return 'public.home';
    }

    /**
     * Check if user can access admin features
     */
    public function canAccessAdmin(): bool
    {
        return $this->isAdmin() && $this->is_verified;
    }

    /**
     * Check if user can access customer features
     */
    public function canAccessCustomer(): bool
    {
        return $this->hasRole('user') && $this->is_verified;
    }

    /**
     * Send the email verification notification using EmailService.
     */
    public function sendEmailVerificationNotification()
    {
        \Log::info('User::sendEmailVerificationNotification çağrıldı', [
            'user_id' => $this->id,
            'email' => $this->email
        ]);
        
        $emailService = app(\App\Services\EmailService::class);
        
        $emailService->sendVerificationEmail([
            'email' => $this->email,
            'firstName' => $this->name,
            'verificationToken' => $this->verification_token ?? \Str::random(60),
        ]);
    }

    /**
     * Send the password reset notification using EmailService.
     */
    public function sendPasswordResetNotification($token)
    {
        \Log::info('User::sendPasswordResetNotification çağrıldı', [
            'user_id' => $this->id,
            'email' => $this->email,
            'token' => $token
        ]);
        
        $emailService = app(\App\Services\EmailService::class);
        
        $emailService->sendPasswordResetEmail([
            'email' => $this->email,
            'firstName' => $this->name,
            'resetToken' => $token,
        ]);
    }
}

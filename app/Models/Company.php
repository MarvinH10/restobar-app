<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    protected $table = 'companies';

    protected $fillable = [
        'name',
        'business_name',
        'ruc',
        'address',
        'phone',
        'email',
        'logo',
        'timezone',
        'currency',
        'status',
        'subscription_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'subscription_expires_at' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function hasValidSubscription(): bool
    {
        return $this->subscription_expires_at === null || $this->subscription_expires_at > now();
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', self::STATUS_SUSPENDED);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function rols()
    {
        return $this->hasMany(Rol::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}

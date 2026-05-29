<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    // Aquí se puede observar una relación de muchos a muchos con las
    // reservas que se hacen
    public function classSessions(): BelongsToMany
    {
        return $this->belongsToMany(ClassSession::class, 'reservations')
                    ->withPivot('status', 'reserved_at')
                    ->withTimestamps();
    }

    public function planThrough(): HasOneThrough
    {
        return $this->hasOneThrough(
            Plan::class,
            Subscription::class,
            'user_id', 
            'id',      
            'id',      
            'plan_id'  
        )->where('subscriptions.status', 'active');
    }

    public function getCurrentPlanAttribute(): ?Plan
    {
        return $this->planThrough;
    }
}
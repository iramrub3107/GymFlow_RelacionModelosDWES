<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Branch extends Model
{
    protected $fillable = ['name', 'address', 'phone'];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    // Permite hacer check-in físico en la sede entera
    public function checkIns(): MorphMany
    {
        return $this->morphMany(CheckIn::class, 'checkable');
    }
}
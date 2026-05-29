<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Activity extends Model
{
    protected $fillable = ['name', 'description'];

    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class);
    }
}

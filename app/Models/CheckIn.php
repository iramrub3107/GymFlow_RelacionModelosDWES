<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CheckIn extends Model {
    protected $fillable = ['user_id', 'checkable_id', 'checkable_type', 'registered_at'];
    protected function casts(): array { return ['registered_at' => 'datetime']; }
    public function checkable(): MorphTo { return $this->morphTo(); }
}
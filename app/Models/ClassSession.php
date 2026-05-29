<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ClassSession extends Model
{
    protected $fillable = ['activity_id', 'room_id', 'instructor_id', 'start_at', 'end_at'];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reservations')
                    ->withPivot('status', 'reserved_at')
                    ->withTimestamps();
    }

    // Permite hacer check-in escaneando el QR de la clase
    public function checkIns(): MorphMany
    {
        return $this->morphMany(CheckIn::class, 'checkable');
    }

    // Traemos solo las clases de la semana para no saturar el controlador
    public function scopeInWeek(Builder $query, string $date): Builder
    {
        $startOfWeek = Carbon::parse($date)->startOfWeek();
        $endOfWeek = Carbon::parse($date)->endOfWeek();
        return $query->whereBetween('start_at', [$startOfWeek, $endOfWeek]);
    }
}
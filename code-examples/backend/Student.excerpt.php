<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'description', 'first_name', 'last_name', 'school_level'])]
class Student extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['collaboration_ended_at' => 'datetime'];
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_account_id');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(StudentInvitation::class);
    }

    public function latestInvitation(): HasOne
    {
        return $this->hasOne(StudentInvitation::class)->latestOfMany();
    }
}

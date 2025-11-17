<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'attended',
        'check_in_time',
        'check_out_time',
        'feedback_rating',
        'feedback_comment',
    ];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'attended' => 'boolean',
    ];

    /**
     * Get the registration that owns the attendance.
     */
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Get the user that owns the attendance through registration.
     */
    public function user()
    {
        return $this->hasOneThrough(
            User::class,           // Target model
            Registration::class,   // Intermediate model
            'id',                  // Foreign key on intermediate model
            'id',                  // Foreign key on target model
            'registration_id',     // Local key on this model
            'user_id'              // Local key on intermediate model
        );
    }

    /**
     * Get the event that owns the attendance through registration.
     */
    public function event()
    {
        return $this->hasOneThrough(
            Event::class,          // Target model
            Registration::class,   // Intermediate model
            'id',                  // Foreign key on intermediate model
            'id',                  // Foreign key on target model
            'registration_id',     // Local key on this model
            'event_id'             // Local key on intermediate model
        );
    }

    /**
     * Get the user directly (alternative method).
     */
    public function getUserAttribute()
    {
        return $this->registration->user;
    }

    /**
     * Get the event directly (alternative method).
     */
    public function getEventAttribute()
    {
        return $this->registration->event;
    }

    /**
     * Scope for attended records.
     */
    public function scopeAttended($query)
    {
        return $query->where('attended', true);
    }

    /**
     * Scope for not attended records.
     */
    public function scopeNotAttended($query)
    {
        return $query->where('attended', false);
    }

    /**
     * Scope for checked in but not checked out.
     */
    public function scopeCurrentlyCheckedIn($query)
    {
        return $query->whereNotNull('check_in_time')->whereNull('check_out_time');
    }

    /**
     * Scope for completed attendance (checked in and out).
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('check_in_time')->whereNotNull('check_out_time');
    }

    /**
     * Calculate attendance duration in minutes.
     */
    public function getDurationAttribute()
    {
        if ($this->check_in_time && $this->check_out_time) {
            return $this->check_in_time->diffInMinutes($this->check_out_time);
        }
        return null;
    }

    /**
     * Check if attendance has feedback.
     */
    public function hasFeedback()
    {
        return !is_null($this->feedback_rating);
    }
}
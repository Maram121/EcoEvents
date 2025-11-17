<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'date',
        'location',
        'capacity',
        'status',
        'image',
        'user_id',
        'category_id', 
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_PUBLISHED = 'published';
    const STATUS_DRAFT = 'draft';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    // Accessor pour l'URL complète de l'image
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/events/default-event.jpg');
    }

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec la catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
 // Relation avec les inscriptions
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Scope pour les événements en attente - CORRIGÉ
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING); // ⬅️ $query au lieu de $this
    }

    // Scope pour les événements approuvés - CORRIGÉ
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED); // ⬅️ $query au lieu de $this
    }

    // Scope pour les événements d'un utilisateur spécifique - CORRIGÉ
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId); // ⬅️ $query au lieu de $this
    }
    
}
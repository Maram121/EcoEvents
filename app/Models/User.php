<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Constantes pour les rôles
    const ROLE_ADMIN = 'admin';
    const ROLE_ORGANIZER = 'organizer';
    const ROLE_PARTICIPANT = 'participant';


     // Add role methods
    public function hasRole($role)
    {
        return $this->role === $role;
    }
    
    // Méthodes de vérification de rôle
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOrganizer()
    {
        return $this->role === self::ROLE_ORGANIZER;
    }

    public function isParticipant()
    {
        return $this->role === self::ROLE_PARTICIPANT;
    }

    // Relation avec les événements (en tant qu'organisateur)
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // Relation avec les inscriptions (en tant que participant)
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Relation avec les articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Relation avec les commentaires
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relation avec les ressources
    public function resources()
    {
        return $this->hasMany(Resource::class);
    }

    // Relation avec les téléchargements
    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    // Méthode pour obtenir les événements auxquels l'utilisateur est inscrit
    public function registeredEvents()
    {
        return $this->belongsToMany(Event::class, 'registrations')
                    ->withPivot('status', 'registration_date')
                    ->withTimestamps();
    }

    // Méthode pour vérifier si l'utilisateur est inscrit à un événement
    public function isRegisteredToEvent($eventId)
    {
        return $this->registrations()->where('event_id', $eventId)->exists();
    }

    // Scope pour les organisateurs
    public function scopeOrganizers($query)
    {
        return $query->where('role', self::ROLE_ORGANIZER);
    }

    // Scope pour les participants
    public function scopeParticipants($query)
    {
        return $query->where('role', self::ROLE_PARTICIPANT);
    }

    // Scope pour les admins
    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }
}
<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RegistrationPolicy
{
    public function view(User $user, Registration $registration)
    {
        return $user->id === $registration->user_id || $user->hasRole('organizer') || $user->hasRole('admin')
            ? Response::allow()
            : Response::deny('You do not own this registration.');
    }

    public function update(User $user, Registration $registration)
    {
        return $user->hasRole('organizer') || $user->hasRole('admin')
            ? Response::allow()
            : Response::deny('Only organizers can update registrations.');
    }

    public function delete(User $user, Registration $registration)
    {
        // Participants can only delete their own registrations that haven't been checked in
        if ($user->id === $registration->user_id && !$registration->has_attended) {
            return Response::allow();
        }

        // Organizers and admins can delete any registration
        if ($user->hasRole('organizer') || $user->hasRole('admin')) {
            return Response::allow();
        }

        return Response::deny('You cannot delete this registration.');
    }
}
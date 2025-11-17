<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registration;
use App\Models\User;
use App\Models\Event;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        // Get all participants
        $participants = User::where('role', User::ROLE_PARTICIPANT)->get();
        
        // Get all published events
        $events = Event::where('status', 'published')->get();

        if ($events->isEmpty()) {
            $this->command->warn('No published events found. Please seed events first.');
            return;
        }

        if ($participants->isEmpty()) {
            $this->command->warn('No participants found. Please seed users first.');
            return;
        }

        $registrationStatuses = ['pending', 'confirmed', 'confirmed', 'confirmed', 'waitlist']; 
        $paymentStatuses = ['unpaid', 'paid', 'paid', 'unpaid']; // Mix of paid and unpaid

        $registrationsCreated = 0;

        foreach ($events as $event) {
            // Determine how many registrations for this event (between 3 and 8)
            $registrationCount = rand(3, min(8, $participants->count()));
            
            // Shuffle participants and take the required number
            $eventParticipants = $participants->shuffle()->take($registrationCount);

            foreach ($eventParticipants as $participant) {
                // Random status and payment status
                $status = $registrationStatuses[array_rand($registrationStatuses)];
                $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];

                // Random registration date (within last 30 days before event date)
                $eventDate = $event->date;
                $maxRegistrationDate = $eventDate->copy()->subDays(1);
                $minRegistrationDate = $eventDate->copy()->subDays(30);
                
                $registrationDate = $this->randomDateBetween(
                    $minRegistrationDate->timestamp,
                    $maxRegistrationDate->timestamp
                );

                // Check if registration already exists
                $existingRegistration = Registration::where('user_id', $participant->id)
                    ->where('event_id', $event->id)
                    ->exists();

                if (!$existingRegistration) {
                    Registration::create([
                        'user_id' => $participant->id,
                        'event_id' => $event->id,
                        'status' => $status,
                        'registration_date' => $registrationDate,
                        'payment_status' => $paymentStatus,
                        'notes' => $this->generateRandomNotes($status, $paymentStatus),
                    ]);

                    $registrationsCreated++;
                }
            }
        }

        $this->command->info("{$registrationsCreated} registrations created successfully!");
    }

    /**
     * Generate random date between two timestamps
     */
    private function randomDateBetween($start, $end)
    {
        $randomTimestamp = mt_rand($start, $end);
        return \Carbon\Carbon::createFromTimestamp($randomTimestamp);
    }

    /**
     * Generate random notes based on status and payment
     */
    private function generateRandomNotes($status, $paymentStatus)
    {
        $notes = [
            'pending' => [
                'En attente de confirmation',
                'Inscription soumise, en attente de validation',
                'Participation souhaitée, en attente des détails'
            ],
            'confirmed' => [
                'Participant confirmé',
                'Inscription validée avec succès',
                'Prêt à participer à l\'événement',
                'Très motivé pour cette initiative écologique'
            ],
            'waitlist' => [
                'Sur liste d\'attente',
                'En attente de désistement',
                'Liste d\'attente - espère pouvoir participer'
            ]
        ];

        $paymentNotes = [
            'unpaid' => [
                'Paiement en attente',
                'À régler sur place',
                'Paiement à effectuer'
            ],
            'paid' => [
                'Paiement effectué',
                'Transaction complétée',
                'Inscription payée'
            ]
        ];

        $randomNote = $notes[$status][array_rand($notes[$status])];
        $randomPaymentNote = $paymentNotes[$paymentStatus][array_rand($paymentNotes[$paymentStatus])];

        // 50% chance to include payment note
        if (rand(0, 1)) {
            return $randomNote . '. ' . $randomPaymentNote;
        }

        return $randomNote;
    }
}
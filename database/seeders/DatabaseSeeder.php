<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Guest;
use App\Models\ContributionClass;
use App\Models\Contribution;
use App\Models\Payment;
use App\Models\Invitation;
use App\Models\Attendance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@eventmg.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin'
        ]);

        // Create demo user
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'super_admin'
        ]);

        // Create event
        $event = Event::create([
            'user_id' => $user->id,
            'name' => 'Wedding of Mary & Peter',
            'type' => 'Wedding',
            'date' => '2026-12-20',
            'time' => '14:00:00',
            'venue' => 'Grand Ballroom, City Center',
            'description' => 'Join us for the wedding celebration of Mary and Peter!',
            'expected_guests' => 150,
            'status' => 'active'
        ]);

        // Create contribution classes
        $bronze = ContributionClass::create([
            'event_id' => $event->id,
            'name' => 'Bronze',
            'amount' => 50000,
            'description' => 'Basic contribution tier'
        ]);

        $silver = ContributionClass::create([
            'event_id' => $event->id,
            'name' => 'Silver',
            'amount' => 100000,
            'description' => 'Mid-tier contribution'
        ]);

        $gold = ContributionClass::create([
            'event_id' => $event->id,
            'name' => 'Gold',
            'amount' => 250000,
            'description' => 'Premium contribution tier'
        ]);

        // Create guests
        $guests = [
            ['event_id' => $event->id, 'name' => 'Alice Johnson', 'phone' => '+1234567890', 'email' => 'alice@example.com', 'category' => 'Family', 'contribution_class_id' => $silver->id],
            ['event_id' => $event->id, 'name' => 'Bob Smith', 'phone' => '+1234567891', 'email' => 'bob@example.com', 'category' => 'Friends', 'contribution_class_id' => $gold->id],
            ['event_id' => $event->id, 'name' => 'Charlie Brown', 'phone' => '+1234567892', 'email' => 'charlie@example.com', 'category' => 'Sponsors', 'contribution_class_id' => $bronze->id],
            ['event_id' => $event->id, 'name' => 'Diana Prince', 'phone' => '+1234567893', 'email' => 'diana@example.com', 'category' => 'VIP Guests', 'contribution_class_id' => $gold->id],
        ];

        foreach ($guests as $guestData) {
            $guest = Guest::create($guestData);

            // Create contribution
            $contribution = Contribution::create([
                'guest_id' => $guest->id,
                'contribution_class_id' => $guest->contribution_class_id,
                'expected_amount' => $guest->contributionClass->amount,
                'paid_amount' => $guest->name === 'Bob Smith' ? $guest->contributionClass->amount : 0,
                'deadline' => '2026-12-15',
                'status' => $guest->name === 'Bob Smith' ? 'completed' : 'pending'
            ]);

            // Create payment if contribution is completed
            if ($contribution->status === 'completed') {
                Payment::create([
                    'contribution_id' => $contribution->id,
                    'amount' => $contribution->expected_amount,
                    'payment_method' => 'Mobile Money',
                    'transaction_reference' => 'TXN-' . time() . '-' . $guest->id,
                    'status' => 'completed'
                ]);
            }

            // Create invitation
            Invitation::create([
                'guest_id' => $guest->id,
                'type' => 'sms',
                'content' => "Dear {$guest->name}, you are invited to the Wedding of Mary & Peter on 20th December 2026 at Grand Ballroom, City Center. Please confirm your attendance.",
                'status' => 'sent',
                'sent_at' => now()
            ]);

            // Create attendance
            Attendance::create([
                'guest_id' => $guest->id,
                'rsvp_status' => $guest->name === 'Alice Johnson' ? 'accepted' : 'pending'
            ]);
        }
    }
}

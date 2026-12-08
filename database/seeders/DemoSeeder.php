<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data for the public demo deployment.
 *
 * Everything here is fixed rather than random so the API looks the same after
 * every boot, including the demo token a visitor copies from /docs.
 */
class DemoSeeder extends Seeder
{
    /** Secret half of the public demo token. Plain token = "1|<secret>". */
    public const DEMO_TOKEN_SECRET = '9f3c7d1e5b8a4c6d2f0e7a1b3c5d8e9f';

    public const DEMO_TOKEN_ID = 1;

    public function run(): void
    {
        $people = [
            ['Demo Organizer', 'demo@eventmanagement.test'],
            ['Layla Hassan', 'layla.hassan@example.com'],
            ['Omar Farouk', 'omar.farouk@example.com'],
            ['Nour El-Sayed', 'nour.elsayed@example.com'],
            ['Youssef Adel', 'youssef.adel@example.com'],
            ['Mariam Khaled', 'mariam.khaled@example.com'],
            ['Karim Mostafa', 'karim.mostafa@example.com'],
            ['Hana Ibrahim', 'hana.ibrahim@example.com'],
        ];

        $users = [];

        foreach ($people as $index => [$name, $email]) {
            $users[] = User::create([
                'name' => $name,
                'email' => $email,
                'email_verified_at' => now(),
                // Same password for every seeded account: "password".
                'password' => Hash::make('password'),
                'created_at' => now()->subDays(90 - ($index * 7)),
                'updated_at' => now()->subDays(90 - ($index * 7)),
            ]);
        }

        $events = [
            ['Cairo Tech Summit 2027', 'Two days of talks on backend engineering, APIs and distributed systems. 40 speakers, 900 attendees.', 18, '09:00', 19, '18:00', 0],
            ['Laravel Egypt Meetup #14', 'Monthly community night. This edition: API versioning, queues at scale, and a live code review.', 6, '18:30', 6, '21:00', 1],
            ['Backend Interview Workshop', 'Mock technical interviews for junior PHP developers, with feedback from working engineers.', 3, '17:00', 3, '20:00', 2],
            ['API Design Deep Dive', 'Half-day workshop on REST resource modelling, pagination, versioning and error contracts.', 11, '10:00', 11, '14:00', 3],
            ['Docker for PHP Teams', 'Hands-on lab: containerising a Laravel app, multi-stage builds, and shipping it to production.', 25, '09:30', 25, '16:00', 4],
            ['Open Source Contribution Night', 'Pair up and land your first pull request on a PHP project. Maintainers on hand all evening.', 9, '19:00', 9, '22:00', 5],
            ['Database Performance Clinic', 'Bring a slow query. We explain the plan, add the index, and measure the difference.', 15, '16:00', 15, '18:30', 6],
            ['Women in Tech Cairo', 'Panel and networking evening with engineers from fintech and e-commerce teams.', 21, '18:00', 21, '21:00', 7],
            ['Testing Laravel APIs', 'Pest and PHPUnit patterns for API tests: factories, fakes, and feature coverage that stays fast.', 30, '17:30', 30, '20:30', 1],
            ['DevOps Fundamentals Bootcamp', 'Three evenings on CI pipelines, deployment targets, logs and monitoring for small teams.', 35, '18:00', 37, '21:00', 3],
            ['Freelance to Full-Time Panel', 'Four developers on moving from freelance contracts into product teams. Q&A included.', 40, '19:00', 40, '21:00', 2],
            ['Alexandria Developers Conference', 'Regional conference for web developers: 25 sessions across backend, frontend and data.', 52, '09:00', 53, '17:00', 4],
        ];

        $created = [];

        foreach ($events as $index => [$name, $description, $startDay, $startTime, $endDay, $endTime, $organizer]) {
            $start = now()->addDays($startDay)->setTimeFromTimeString($startTime);
            $end = now()->addDays($endDay)->setTimeFromTimeString($endTime);

            $created[] = Event::create([
                'user_id' => $users[$organizer]->id,
                'name' => $name,
                'description' => $description,
                'start_time' => $start,
                'end_time' => $end,
                'created_at' => now()->subDays(30 - $index),
                'updated_at' => now()->subDays(30 - $index),
            ]);
        }

        foreach ($created as $eventIndex => $event) {
            $attendeeCount = 3 + ($eventIndex % 5);

            for ($i = 0; $i < $attendeeCount; $i++) {
                $user = $users[($eventIndex + $i + 1) % count($users)];

                Attendee::firstOrCreate([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                ]);
            }
        }

        // Fixed-id token so the documented demo token never changes.
        DB::table('personal_access_tokens')->insert([
            'id' => self::DEMO_TOKEN_ID,
            'tokenable_type' => User::class,
            'tokenable_id' => $users[0]->id,
            'name' => 'demo-token',
            'token' => hash('sha256', self::DEMO_TOKEN_SECRET),
            'abilities' => json_encode(['*']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($this->command) {
            $this->command->info('Demo token: '.self::DEMO_TOKEN_ID.'|'.self::DEMO_TOKEN_SECRET);
        }
    }
}

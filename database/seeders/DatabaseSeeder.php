<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Speaker;
use App\Models\Session;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Events
        $event1 = Event::create([
            'name' => 'Tech Conference 2024',
            'description' => 'Annual technology conference featuring the latest innovations in software development',
            'start_date' => '2024-12-01',
            'end_date' => '2024-12-03',
            'location' => 'San Francisco, CA',
        ]);

        $event2 = Event::create([
            'name' => 'Web Development Summit',
            'description' => 'A gathering of web developers to discuss modern frameworks and best practices',
            'start_date' => '2024-11-15',
            'end_date' => '2024-11-16',
            'location' => 'New York, NY',
        ]);

        // Create Speakers for Event 1
        $speaker1 = Speaker::create([
            'event_id' => $event1->id,
            'name' => 'John Doe',
            'bio' => 'Senior Software Engineer with 15 years of experience in web development',
            'email' => 'john.doe@example.com',
        ]);

        $speaker2 = Speaker::create([
            'event_id' => $event1->id,
            'name' => 'Jane Smith',
            'bio' => 'Full-stack developer and tech blogger',
            'email' => 'jane.smith@example.com',
        ]);

        $speaker3 = Speaker::create([
            'event_id' => $event1->id,
            'name' => 'Mike Johnson',
            'bio' => 'Cloud architect specializing in scalable systems',
            'email' => 'mike.johnson@example.com',
        ]);

        // Create Speakers for Event 2
        $speaker4 = Speaker::create([
            'event_id' => $event2->id,
            'name' => 'Sarah Williams',
            'bio' => 'Frontend specialist and UI/UX enthusiast',
            'email' => 'sarah.williams@example.com',
        ]);

        $speaker5 = Speaker::create([
            'event_id' => $event2->id,
            'name' => 'David Brown',
            'bio' => 'Backend developer with expertise in Laravel and Node.js',
            'email' => 'david.brown@example.com',
        ]);

        // Create Sessions for Event 1
        $session1 = Session::create([
            'event_id' => $event1->id,
            'title' => 'Introduction to Laravel 12',
            'description' => 'Learn about the new features in Laravel 12',
            'start_time' => '2024-12-01 09:00:00',
            'end_time' => '2024-12-01 10:30:00',
        ]);

        $session2 = Session::create([
            'event_id' => $event1->id,
            'title' => 'Building Scalable APIs',
            'description' => 'Best practices for creating RESTful APIs that scale',
            'start_time' => '2024-12-01 11:00:00',
            'end_time' => '2024-12-01 12:30:00',
        ]);

        $session3 = Session::create([
            'event_id' => $event1->id,
            'title' => 'Cloud Architecture Patterns',
            'description' => 'Modern patterns for building cloud-native applications',
            'start_time' => '2024-12-01 14:00:00',
            'end_time' => '2024-12-01 15:30:00',
        ]);

        // Create Sessions for Event 2
        $session4 = Session::create([
            'event_id' => $event2->id,
            'title' => 'Modern Frontend Frameworks',
            'description' => 'Comparison of React, Vue, and Svelte',
            'start_time' => '2024-11-15 09:00:00',
            'end_time' => '2024-11-15 10:30:00',
        ]);

        $session5 = Session::create([
            'event_id' => $event2->id,
            'title' => 'Backend Development with Laravel',
            'description' => 'Deep dive into Laravel ecosystem',
            'start_time' => '2024-11-15 11:00:00',
            'end_time' => '2024-11-15 12:30:00',
        ]);

        // Assign Speakers to Sessions (Event 1)
        $session1->speakers()->attach([$speaker1->id, $speaker2->id]);
        $session2->speakers()->attach([$speaker1->id]);
        $session3->speakers()->attach([$speaker3->id]);

        // Assign Speakers to Sessions (Event 2)
        $session4->speakers()->attach([$speaker4->id]);
        $session5->speakers()->attach([$speaker5->id, $speaker4->id]);

        $this->command->info('Database seeded successfully!');
    }
}

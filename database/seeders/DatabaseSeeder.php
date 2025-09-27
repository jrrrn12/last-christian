<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employer;
use App\Models\Job;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name'  => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $employer = Employer::factory()->create([
            'user_id' => $user->id,
            'name'    => 'Tech Corp',
        ]);

        $tags = Tag::factory(10)->create();

        Job::factory(20)->create([
            'employer_id' => $employer->id,
        ])->each(function ($job) use ($tags) {
            $job->tags()->attach($tags->random(2));
        });
    }
}

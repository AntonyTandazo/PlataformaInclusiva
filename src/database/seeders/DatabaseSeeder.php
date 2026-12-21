<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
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
        $this->call([
            BadgeSeeder::class,
            PetSpeciesSeeder::class,
            Course::exists() ? SignPracticeSeeder::class : CourseSeeder::class,
        ]);

        if (! app()->environment('local', 'testing')) {
            return;
        }
        // Idempotent: the entrypoint runs `db:seed --force` on every container start.
        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        if (! $testUser->hasVerifiedEmail()) {
            $testUser->forceFill(['email_verified_at' => now()])->save();
        }
    }
}

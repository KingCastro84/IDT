<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\SeederService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(SeederService::class);

        $this->command->info('==============================================');
        $this->command->info('  IDReady Interactive Database Seeder');
        $this->command->info('==============================================');
        $this->command->newLine();

        // ---- Superadmin ----
        if ($this->command->confirm('Create a superadmin user?', true)) {
            $this->seedSuperAdmin($service);
        } else {
            $this->command->warn('Skipping superadmin creation.');
        }

        $this->command->newLine();

        // ---- Applicants ----
        if ($this->command->confirm('Seed applicant records?', true)) {
            $this->seedApplicants($service);
        } else {
            $this->command->warn('Skipping applicant records.');
        }

        $this->command->newLine();
        $this->command->info('Seeding complete.');
    }

    protected function seedSuperAdmin(SeederService $service): void
    {
        $this->command->info('--- Superadmin User ---');

        $name = $this->command->ask('Full name', 'Super Admin');
        $username = $this->command->ask('Username', 'admin');

        while (User::where('username', $username)->exists()) {
            $username = $this->command->ask("Username '{$username}' is already taken. Choose another:", null);
            if (!$username) {
                $this->command->error('Username cannot be empty.');
                $username = $this->command->ask('Username', 'admin');
            }
        }

        $email = $this->command->ask('Email', 'admin@idready.go.ke');

        while (User::where('email', $email)->exists()) {
            $email = $this->command->ask("Email '{$email}' is already registered. Choose another:", null);
            if (!$email) {
                $this->command->error('Email cannot be empty.');
                $email = $this->command->ask('Email', 'admin@idready.go.ke');
            }
        }

        $password = $this->command->secret('Password');
        if ($password === null || $password === '') {
            $this->command->warn('Hidden input unavailable — entering password visibly.');
            $password = $this->command->ask('Password');
        }
        if (!$password) {
            $password = 'admin123';
            $this->command->warn("Empty password — using default: {$password}");
        }

        while (true) {
            $confirm = $this->command->secret('Confirm password');
            if ($confirm === null || $confirm === '') {
                $confirm = $this->command->ask('Confirm password');
            }
            if ($password === $confirm) {
                break;
            }
            $this->command->error('Passwords do not match. Try again.');
            $password = $this->command->secret('Password');
            if ($password === null || $password === '') {
                $password = $this->command->ask('Password');
            }
        }

        $role = $this->command->choice('Role', ['superadmin', 'admin', 'staff'], 0);

        $user = $service->createUser([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ]);

        $this->command->info("✓ Superadmin created: {$user->username} ({$user->email})");
    }

    protected function seedApplicants(SeederService $service): void
    {
        $this->command->info('--- Applicant Records ---');

        $mode = $this->command->choice(
            'How to seed applicants?',
            ['Curated sample (5)', 'Random generated', 'Both'],
            0
        );

        if (in_array($mode, ['Curated sample (5)', 'Both'])) {
            $created = $service->seedCuratedApplicants();
            $this->command->info("✓ Curated applicants seeded: {$created}");
        }

        if (in_array($mode, ['Random generated', 'Both'])) {
            $count = (int) $this->command->ask('How many random applicants?', 10);
            $count = max(1, min($count, 100));
            $created = $service->seedRandomApplicants($count);
            $this->command->info("✓ Random applicants seeded: {$created}");
        }
    }
}

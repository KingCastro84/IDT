<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SeederService
{
    /**
     * Create a user (superadmin/admin/staff) — shared by terminal & web.
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'email_verified_at' => now(),
            'password' => Hash::make($data['password']),
            'role' => $data['role'] ?? 'staff',
            'is_active' => $data['is_active'] ?? true,
            'last_login_at' => now(),
        ]);
    }

    /**
     * Seed the curated set of applicants. Skips existing ID numbers.
     */
    public function seedCuratedApplicants(): int
    {
        $created = 0;
        foreach ($this->curatedApplicants() as $data) {
            if (Applicant::where('national_id_number', $data['national_id_number'])->exists()) {
                continue;
            }
            Applicant::create($data);
            $created++;
        }

        return $created;
    }

    /**
     * Seed a number of randomly generated applicants.
     */
    public function seedRandomApplicants(int $count): int
    {
        $count = max(1, min($count, 100));
        $created = 0;

        $firstNames = ['James', 'Amina', 'Peter', 'Grace', 'David', 'Faith', 'Brian', 'Lucy', 'Samuel', 'Mercy', 'Kevin', 'Diana', 'George', 'Esther', 'Collins'];
        $lastNames = ['Mwangi', 'Hassan', 'Otieno', 'Wanjiku', 'Kipchoge', 'Njeri', 'Omondi', 'Atieno', 'Kimani', 'Achieng', 'Kariuki', 'Wambui', 'Kamau', 'Mutua', 'Chebet'];
        $centers = ['Nairobi Central', 'Mombasa Office', 'Kisumu Center', 'Nakuru Branch', 'Eldoret Office', 'Thika Station', 'Machakos Desk', 'Kitui Sub-Centre'];
        $statuses = ['pending', 'approved', 'processing', 'ready', 'collected', 'rejected'];
        $locations = ['Nairobi HQ', 'Mombasa Office', 'Kisumu Center', 'Nakuru Branch', 'Eldoret Office', null];

        $faker = \Faker\Factory::create();

        for ($i = 0; $i < $count; $i++) {
            $idNumber = $this->uniqueIdNumber();
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];

            Applicant::create([
                'national_id_number' => $idNumber,
                'applicant_name' => "{$firstName} {$lastName}",
                'email' => strtolower($firstName . '.' . $lastName . '.' . rand(1, 99)) . '@email.co.ke',
                'phone_number' => '+2547' . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                'registration_center' => $centers[array_rand($centers)],
                'application_date' => $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
                'status' => $statuses[array_rand($statuses)],
                'collection_location' => $locations[array_rand($locations)],
                'notes' => rand(0, 3) === 0 ? 'Additional verification requested.' : null,
            ]);

            $created++;
        }

        return $created;
    }

    public function curatedApplicants(): array
    {
        return [
            [
                'national_id_number' => 'ID-2026-000001',
                'applicant_name' => 'James Mwangi',
                'email' => 'james.mwangi@email.co.ke',
                'phone_number' => '+254712345678',
                'registration_center' => 'Nairobi Central',
                'application_date' => '2026-01-15',
                'status' => 'collected',
                'collection_location' => 'Nairobi HQ',
            ],
            [
                'national_id_number' => 'ID-2026-000002',
                'applicant_name' => 'Amina Hassan',
                'email' => 'amina.h@email.co.ke',
                'phone_number' => '+254723456789',
                'registration_center' => 'Mombasa Office',
                'application_date' => '2026-02-20',
                'status' => 'approved',
                'collection_location' => 'Mombasa Office',
            ],
            [
                'national_id_number' => 'ID-2026-000003',
                'applicant_name' => 'Peter Otieno',
                'email' => 'peter.o@email.co.ke',
                'phone_number' => '+254734567890',
                'registration_center' => 'Kisumu Center',
                'application_date' => '2026-03-10',
                'status' => 'processing',
            ],
            [
                'national_id_number' => 'ID-2026-000004',
                'applicant_name' => 'Grace Wanjiku',
                'email' => 'grace.w@email.co.ke',
                'phone_number' => '+254745678901',
                'registration_center' => 'Nakuru Branch',
                'application_date' => '2026-04-05',
                'status' => 'pending',
            ],
            [
                'national_id_number' => 'ID-2026-000005',
                'applicant_name' => 'David Kipchoge',
                'email' => 'david.k@email.co.ke',
                'phone_number' => '+254756789012',
                'registration_center' => 'Eldoret Office',
                'application_date' => '2026-05-12',
                'status' => 'rejected',
                'notes' => 'Documents incomplete — missing proof of residence',
            ],
        ];
    }

    private function uniqueIdNumber(): string
    {
        $year = date('Y');
        for ($i = 0; $i < 20; $i++) {
            $id = 'ID-' . $year . '-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            if (!Applicant::where('national_id_number', $id)->exists()) {
                return $id;
            }
        }

        return 'ID-' . $year . '-' . str_pad(Applicant::count() + rand(1, 999), 6, '0', STR_PAD_LEFT);
    }
}

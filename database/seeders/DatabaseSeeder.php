<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Applicant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin
        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@idready.go.ke',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'role' => 'superadmin',
            'is_active' => true,
            'last_login_at' => now(),
        ]);

        // Sample applicants
        $applicants = [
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

        foreach ($applicants as $data) {
            Applicant::create($data);
        }
    }
}

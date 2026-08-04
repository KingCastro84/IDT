<?php

namespace Database\Seeders;

use App\Services\SeederService;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        app(SeederService::class)->seedCuratedApplicants();
    }
}

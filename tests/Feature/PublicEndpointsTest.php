<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\RateLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\TestSeeder::class);
    }

    public function test_stats_endpoint_returns_record_counts(): void
    {
        $response = $this->getJson('/api/admin/stats');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_records', Applicant::count())
            ->assertJsonPath('data.ready_for_collection', Applicant::where('status', 'ready')->count())
            ->assertJsonStructure([
                'success',
                'data' => ['records', 'total_records', 'ready_for_collection', 'today_new', 'today_actions'],
            ]);
    }

    public function test_status_check_finds_record_by_dashed_id(): void
    {
        $response = $this->postJson('/api/check-status', [
            'national_id' => 'ID-2026-000001',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'collected')
            ->assertJsonPath('data.applicant_name', 'James Mwangi');
    }

    public function test_status_check_finds_record_by_undashed_id(): void
    {
        $response = $this->postJson('/api/check-status', [
            'national_id' => 'ID2026000002',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'approved')
            ->assertJsonPath('data.applicant_name', 'Amina Hassan');
    }

    public function test_status_check_returns_not_found_for_unknown_id(): void
    {
        $response = $this->postJson('/api/check-status', [
            'national_id' => 'ID-9999-999999',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.status', 'not_found');
    }

    public function test_status_check_records_rate_limit_row(): void
    {
        $this->postJson('/api/check-status', [
            'national_id' => 'ID-2026-000001',
        ])->assertOk();

        $this->assertDatabaseHas('rate_limits', [
            'endpoint' => 'check-status',
        ]);
    }

    public function test_contact_submission_succeeds(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Test subject',
            'message' => 'This is a test message.',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('rate_limits', [
            'endpoint' => 'contact',
        ]);
    }

    public function test_status_check_rate_limits_at_ten_requests(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/check-status', [
                'national_id' => "ID-2026-00000$i",
            ])->assertOk();
        }

        $this->postJson('/api/check-status', [
            'national_id' => 'ID-2026-000001',
        ])->assertStatus(429);
    }
}

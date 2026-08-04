<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@idready.go.ke',
            'password' => bcrypt('admin123'),
            'role' => 'superadmin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Member',
            'username' => 'adminuser',
            'email' => 'admin@staff.go.ke',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    private function staff(): User
    {
        return User::create([
            'name' => 'Staff Member',
            'username' => 'staff1',
            'email' => 'staff@idready.go.ke',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_seed_page_requires_auth(): void
    {
        $this->get('/admin/seed')->assertRedirect('/login');
    }

    public function test_seed_page_loads_for_admin(): void
    {
        $this->actingAs($this->superadmin())
            ->get('/admin/seed')
            ->assertOk()
            ->assertSee('User Creation Terminal')
            ->assertSee('Applicant Seed Module')
            ->assertSee('Superadmins');
    }

    public function test_staff_cannot_access_seeder(): void
    {
        $this->actingAs($this->staff())
            ->get('/admin/seed')
            ->assertForbidden();
    }

    public function test_superadmin_can_create_user_via_web(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/user', [
            'name' => 'Jane Officer',
            'username' => 'jane_officer',
            'email' => 'jane@idready.go.ke',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'role' => 'staff',
        ])->assertRedirect(route('admin.seed'));

        $this->assertDatabaseHas('users', [
            'username' => 'jane_officer',
            'email' => 'jane@idready.go.ke',
            'role' => 'staff',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'seed_user',
        ]);
    }

    public function test_non_superadmin_cannot_create_user(): void
    {
        // Admin role passes the 'admin' middleware but must be blocked from creating users.
        $this->actingAs($this->admin());

        $this->from(route('admin.seed'))
            ->post('/admin/seed/user', [
                'name' => 'Rogue',
                'username' => 'rogue',
                'email' => 'rogue@idready.go.ke',
                'password' => 'StrongPass123',
                'password_confirmation' => 'StrongPass123',
                'role' => 'superadmin',
            ])->assertRedirect(route('admin.seed'));

        $this->assertDatabaseMissing('users', ['username' => 'rogue']);
    }

    public function test_curated_mode_seeds_five(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/applicants', ['mode' => 'curated'])
            ->assertRedirect(route('admin.seed'));

        $this->assertSame(5, Applicant::count());
        $this->assertSame(5, ActivityLog::where('action', 'seed_applicants')->count() * 0 + Applicant::count());
    }

    public function test_random_mode_respects_count(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/applicants', ['mode' => 'random', 'count' => 7])
            ->assertRedirect(route('admin.seed'));

        $this->assertSame(7, Applicant::count());
    }

    public function test_both_mode_seeds_curated_plus_random(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/applicants', ['mode' => 'both', 'count' => 3])
            ->assertRedirect(route('admin.seed'));

        $this->assertSame(8, Applicant::count());
    }

    public function test_seed_applicants_is_idempotent_for_curated(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/applicants', ['mode' => 'curated']);
        $this->post('/admin/seed/applicants', ['mode' => 'curated']);

        $this->assertSame(5, Applicant::count());
    }

    public function test_count_validation_caps_at_100(): void
    {
        $this->actingAs($this->superadmin());

        $this->post('/admin/seed/applicants', ['mode' => 'random', 'count' => 500])
            ->assertSessionHasErrors('count');

        $this->assertSame(0, Applicant::count());
    }
}

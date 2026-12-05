<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class DashboardPollingCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_server_error_from_polling_is_not_cached(): void
    {
        $operator = User::factory()->create(['role' => 'receptionist']);
        Log::spy();
        DB::listen(function () {
            throw new \RuntimeException('Simulated polling failure');
        });

        $response = $this->actingAs($operator)->getJson(route('dashboard.latest'));

        $response->assertStatus(500);
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
    }

    public function test_polling_responses_are_not_cached_for_guests_and_operators(): void
    {
        $guest = $this->getJson(route('dashboard.latest'));
        $guest->assertUnauthorized();
        $this->assertStringContainsString('no-store', $guest->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $guest->headers->get('Cache-Control'));

        $unauthorized = $this->actingAs(User::make(['role' => 'guest']))->getJson(route('dashboard.latest'));
        $unauthorized->assertForbidden();
        $this->assertStringContainsString('no-store', $unauthorized->headers->get('Cache-Control'));

        $operator = User::factory()->create(['role' => 'receptionist']);
        $visit = Visit::create([
            'visitor_name' => 'Pengunjung Uji',
            'visitor_phone' => '081234567890',
            'visitor_institution' => 'Instansi Uji',
            'purpose' => 'Uji',
            'qr_code_token' => 'badge-test-token',
            'status' => Visit::STATUS_PENDING,
            'visit_type' => Visit::TYPE_MEET,
        ]);
        $response = $this->actingAs($operator)->getJson(route('dashboard.latest'));
        $response->assertOk()->assertJsonStructure(['visits', 'total', 'selected_day', 'counts'])
            ->assertJsonPath('visits.0.qr_code_token', $visit->qr_code_token);
        $this->get(route('badge', $visit->qr_code_token))->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
    }
}

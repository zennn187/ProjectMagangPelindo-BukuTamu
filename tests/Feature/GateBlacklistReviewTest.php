<?php

namespace Tests\Feature;

use App\Models\Blacklist;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class GateBlacklistReviewTest extends TestCase
{
    use RefreshDatabase;

    private function register(string $institution, string $expectedStatus): Visit
    {
        $response = $this->postJson(route('gate.store'), [
            'visitor_name' => 'Pengunjung Uji',
            'identity_number' => '1234567890123456',
            'visitor_institution' => $institution,
            'purpose' => 'Uji',
            'person_to_meet' => 'Petugas Uji',
            'visitor_phone' => '081234567890',
            'consent' => true,
        ])->assertOk()
            ->assertJsonPath('status', $expectedStatus)
            ->assertDontSee('Catatan rahasia uji')
            ->assertDontSee('blacklist');

        if ($expectedStatus === Visit::STATUS_PENDING) {
            $response->assertJsonPath('notice', 'Silakan tunjukkan identitas kepada petugas di pos.')
                ->assertJsonPath('check_in_time', null)
                ->assertDontSee('Barcode checkout');
        } else {
            $response->assertJsonPath('notice', null)
                ->assertSee('Barcode checkout');
        }

        return Visit::query()->latest('id')->firstOrFail();
    }

    public function test_normal_gate_registration_remains_active_and_records_entry(): void
    {
        Bus::fake();
        $visit = $this->register('Instansi Uji', Visit::STATUS_ACTIVE);
        $this->assertSame(Visit::STATUS_ACTIVE, $visit->status);
        $this->assertDatabaseHas('gate_logs', ['visit_id' => $visit->id, 'direction' => 'in']);
        $this->get(route('badge', $visit->qr_code_token))->assertOk();
    }

    public function test_blacklisted_gate_visit_requires_staff_approval_before_entry(): void
    {
        Bus::fake();
        Blacklist::create(['name_or_institution' => 'Instansi Uji', 'reason' => 'Catatan rahasia uji']);
        $visit = $this->register('  INSTANSI  UJI  ', Visit::STATUS_PENDING);
        $this->assertSame(Visit::STATUS_PENDING, $visit->status);
        $this->assertNull($visit->check_in_time);
        $this->get(route('badge', $visit->qr_code_token))->assertNotFound();
        $this->get(route('gate.pass', $visit->checkout_token))->assertNotFound();
        $this->assertDatabaseMissing('gate_logs', ['visit_id' => $visit->id, 'direction' => 'in']);
        $this->assertDatabaseHas('visit_status_histories', ['visit_id' => $visit->id, 'action' => 'gate-review-required', 'to_status' => 'pending']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->getJson(route('dashboard.latest'))->assertJsonPath('blacklist_alerts', 1);
        $this->getJson(route('dashboard.latest'))->assertJsonPath('blacklist_alerts', 0);
        $security = User::factory()->create(['role' => 'security']);
        $this->actingAs($security)->get(route('dashboard'))->assertSee('Perlu Pemeriksaan')->assertSee('data-gate-review-required="1"', false);
        $this->get(route('gate-reports.index'))->assertSee('Periksa di Dashboard');
        $this->getJson(route('dashboard.latest'))->assertJsonPath('visits.0.gate_review_required', true);
        $this->actingAs($admin)->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertUnprocessable();
        $this->assertSame(Visit::STATUS_PENDING, $visit->fresh()->status);
        $this->actingAs($security)->postJson(route('visits.wait', $visit))->assertOk();
        $this->assertSame(Visit::STATUS_WAITING, $visit->fresh()->status);
        $this->get(route('dashboard'))->assertSee('data-gate-review-required="1"', false);
        $this->get(route('gate-reports.index'))->assertSee('Periksa di Dashboard');
        $this->getJson(route('dashboard.latest'))->assertJsonPath('visits.0.gate_review_required', true);
        $this->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertUnprocessable();
        $this->postJson(route('visits.check-in', $visit))->assertOk();
        $this->assertSame(Visit::STATUS_ACTIVE, $visit->fresh()->status);
        $this->get(route('badge', $visit->qr_code_token))->assertOk();
        $this->get(route('gate.pass', $visit->checkout_token))->assertOk();
        $this->assertDatabaseHas('gate_logs', ['visit_id' => $visit->id, 'direction' => 'in']);
        $this->assertDatabaseHas('visit_status_histories', ['visit_id' => $visit->id, 'from_status' => 'waiting', 'to_status' => 'active']);
        $this->getJson(route('dashboard.latest'))->assertJsonPath('visits.0.gate_review_required', false);
        $this->postJson(route('gate.scan'), ['code' => $visit->checkout_token])->assertOk();
        $this->assertSame(Visit::STATUS_COMPLETED, $visit->fresh()->status);
        $this->postJson(route('gate.scan'), ['code' => $visit->checkout_token])->assertUnprocessable();
        $this->assertDatabaseCount('gate_logs', 2);
    }

    public function test_staff_can_reject_a_gate_visit_awaiting_review(): void
    {
        Bus::fake();
        Blacklist::create(['name_or_institution' => 'Instansi Uji', 'reason' => 'Catatan rahasia uji']);
        $visit = $this->register('Instansi Uji', Visit::STATUS_PENDING);
        $this->actingAs(User::factory()->create(['role' => 'security']))
            ->postJson(route('visits.reject', $visit))->assertOk();
        $this->assertSame(Visit::STATUS_REJECTED, $visit->fresh()->status);
        $this->get(route('gate.pass', $visit->checkout_token))->assertNotFound();
        $this->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertUnprocessable();
        $this->assertDatabaseMissing('gate_logs', ['visit_id' => $visit->id, 'direction' => 'in']);
        $this->assertDatabaseHas('visit_status_histories', ['visit_id' => $visit->id, 'from_status' => 'pending', 'to_status' => 'rejected']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Blacklist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class BlacklistDetectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_kiosk_exact_matches_and_admin_receives_each_warning_once(): void
    {
        Bus::fake();
        Blacklist::create(['name_or_institution' => 'Politeknik Bengkalis', 'reason' => 'Catatan internal uji']);

        $matches = ['Politeknik Bengkalis', 'POLITEKNIK BENGKALIS', 'politeknik bengkalis',
            'PoLiTeKnIk BeNgKaLiS', 'Politeknik  Bengkalis', ' Politeknik Bengkalis '];
        $others = ['Politeknik Bengkalis Dumai', 'Politeknik Negeri Bengkalis', 'Politeknik Bengkalis Cabang Lain'];

        foreach (array_merge($matches, $others) as $index => $institution) {
            $this->postJson(route('kiosk.store'), [
                'visitor_name' => 'Tamu Uji',
                'visitor_phone' => '081234567890',
                'visitor_institution' => $institution,
                'purpose' => 'Pengujian',
                'visit_type' => 'meet',
                'consent' => true,
            ])->assertOk()
                ->assertJsonPath('blacklisted', $index < count($matches))
                ->assertDontSee('Catatan internal uji');
        }

        $this->assertDatabaseCount('visits', 9);
        $this->assertDatabaseHas('visits', ['visitor_institution' => 'Politeknik Bengkalis', 'status' => 'pending']);

        $this->actingAs(User::factory()->create(['role' => 'receptionist']))
            ->getJson(route('dashboard.latest', ['search' => 'Politeknik  Bengkalis']))
            ->assertOk()->assertJsonMissingPath('blacklist_alerts')
            ->assertJsonPath('visits.0.blacklist_match', false);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson(route('dashboard.latest', ['search' => 'Politeknik  Bengkalis']))
            ->assertOk()->assertJsonPath('blacklist_alerts', 6)
            ->assertJsonPath('visits.0.blacklist_match', true);
        $this->getJson(route('dashboard.latest'))->assertJsonPath('blacklist_alerts', 0);
    }

    public function test_admin_cannot_create_a_duplicate_with_different_spacing_and_case(): void
    {
        Blacklist::create(['name_or_institution' => 'Politeknik  Bengkalis', 'reason' => 'Uji']);
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('admin.blacklists.store'), ['name_or_institution' => 'POLITEKNIK BENGKALIS', 'reason' => 'Uji'])
            ->assertSessionHasErrors('name_or_institution');
        $this->assertDatabaseCount('blacklists', 1);
    }
}

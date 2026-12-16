<?php

namespace Tests\Feature;

use App\Exports\VisitsExport;
use App\Models\Blacklist;
use App\Models\GateLog;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class OperatorAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_can_only_access_and_export_their_own_report(): void
    {
        $this->freezeTime();
        $kiosk = $this->visit(Visit::SOURCE_KIOSK);
        $gate = $this->visit(Visit::SOURCE_GATE);
        Excel::fake();
        Excel::matchByRegex();

        foreach ([
            ['receptionist', 'admin.reports', 'admin.reports.gate', $kiosk, $gate],
            ['security', 'admin.reports.gate', 'admin.reports', $gate, $kiosk],
        ] as [$role, $allowed, $denied, $own, $other]) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get(route($allowed.'.index'))->assertOk()
                ->assertSee($own->visitor_name)->assertDontSee($other->visitor_name);
            $this->get(route($denied.'.index'))->assertForbidden();
            $this->get(route($denied.'.export'))->assertForbidden();
            $this->get(route('visits.photo', $other))->assertForbidden();
            $this->postJson(route('visits.check-in', $other))->assertForbidden();
            $this->getJson(route('dashboard.latest'))->assertOk()
                ->assertJsonFragment(['id' => $own->id])->assertJsonMissing(['id' => $other->id]);
            $this->get(route($allowed.'.export'))->assertOk();
            $filename = $own->source === Visit::SOURCE_GATE ? 'laporan-gate' : 'laporan-buku-tamu';
            Excel::assertDownloaded('/^'.$filename.'.*\.xlsx$/', function (VisitsExport $export) use ($own) {
                return $export->query()->pluck('id')->all() === [$own->id]
                    && $export->headings() === ['Tanggal', 'Instansi', 'Status', 'Check-in', 'Check-out'];
            });
        }

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach (['admin.reports' => $kiosk, 'admin.reports.gate' => $gate] as $report => $visit) {
            $this->get(route($report.'.export'))->assertOk();
            $filename = $visit->source === Visit::SOURCE_GATE ? 'laporan-gate' : 'laporan-buku-tamu';
            Excel::assertDownloaded('/^'.$filename.'.*\.xlsx$/', fn (VisitsExport $export) =>
                $export->query()->pluck('id')->all() === [$visit->id] && in_array('No. Identitas', $export->headings(), true));
        }
    }

    public function test_blacklist_is_read_only_and_hides_internal_reason_for_operators(): void
    {
        Blacklist::create(['name_or_institution' => 'Instansi Uji', 'reason' => 'Alasan internal uji']);

        foreach (['receptionist', 'security'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get(route('admin.blacklists.index'))->assertOk()
                ->assertSee('Instansi Uji')->assertDontSee('Alasan internal uji');
            $this->post(route('admin.blacklists.store'), ['name_or_institution' => 'Entri baru'])->assertForbidden();
        }
    }

    public function test_operator_can_download_an_actual_xlsx_recap(): void
    {
        $this->visit(Visit::SOURCE_GATE);
        $this->actingAs(User::factory()->create(['role' => 'security']))
            ->get(route('admin.reports.gate.export'))
            ->assertOk()
            ->assertDownload()
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_security_records_approved_kiosk_entry_once_without_approving_it(): void
    {
        $visit = $this->visit(Visit::SOURCE_KIOSK);
        $security = User::factory()->create(['role' => 'security']);
        $this->actingAs($security)->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertUnprocessable();
        $this->assertDatabaseCount('gate_logs', 0);

        $this->actingAs(User::factory()->create(['role' => 'receptionist']));
        $this->get(route('admin.employees.index'))->assertOk()->assertDontSee(route('admin.employees.create'));
        $this->get(route('admin.employees.create'))->assertForbidden();
        $this->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertForbidden();
        $this->postJson(route('visits.check-in', $visit))->assertOk();

        $this->actingAs($security);
        $this->get(route('admin.employees.index'))->assertForbidden();
        $this->get(route('visits.queue'))->assertForbidden();
        $this->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertOk()->assertJsonPath('event.id', $visit->id);
        $this->postJson(route('gate.scan'), ['code' => $visit->qr_code_token])->assertUnprocessable();
        $this->assertDatabaseCount('gate_logs', 1);
        $this->assertDatabaseHas('gate_logs', ['visit_id' => $visit->id, 'direction' => GateLog::DIRECTION_IN]);
    }

    private function visit(string $source): Visit
    {
        return Visit::create([
            'visitor_name' => 'Tamu Uji '.$source,
            'visitor_institution' => 'Instansi Uji',
            'visitor_phone' => '080000000000',
            'purpose' => 'Pengujian akses',
            'status' => Visit::STATUS_PENDING,
            'qr_code_token' => Str::random(32),
            'source' => $source,
        ]);
    }
}


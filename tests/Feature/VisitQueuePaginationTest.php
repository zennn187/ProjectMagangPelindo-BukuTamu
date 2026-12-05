<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VisitQueuePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_open_and_history_queues_show_five_records_with_independent_page_links(): void
    {
        $user = User::factory()->create(['role' => 'receptionist']);

        for ($number = 1; $number <= 6; $number++) {
            $openVisit = Visit::create([
                'visitor_name' => "Antrean uji {$number}",
                'visitor_phone' => '081234567890',
                'visitor_institution' => 'PT Contoh',
                'purpose' => 'Uji pagination',
                'qr_code_token' => "open-queue-test-{$number}",
                'status' => Visit::STATUS_PENDING,
                'visit_type' => Visit::TYPE_MEET,
            ]);

            $historyVisit = Visit::create([
                'visitor_name' => "Riwayat uji {$number}",
                'visitor_phone' => '081234567890',
                'visitor_institution' => 'PT Contoh',
                'purpose' => 'Uji pagination',
                'qr_code_token' => "history-queue-test-{$number}",
                'status' => Visit::STATUS_COMPLETED,
                'visit_type' => Visit::TYPE_MEET,
            ]);

            DB::table('visits')->where('id', $openVisit->id)->update([
                'created_at' => now()->addSeconds($number),
            ]);
            DB::table('visits')->where('id', $historyVisit->id)->update([
                'updated_at' => now()->addSeconds($number),
            ]);
        }

        $filters = [
            'open_search' => 'Antrean uji',
            'history_search' => 'Riwayat uji',
        ];
        $response = $this->actingAs($user)->get(route('visits.queue', $filters));

        $response->assertOk()
            ->assertSee('open_page=2')
            ->assertSee('history_page=2');

        preg_match('/<ul id="open-visit-list"[^>]*>(.*?)<\/ul>/s', $response->getContent(), $openList);
        preg_match('/<ul id="history-visit-list"[^>]*>(.*?)<\/ul>/s', $response->getContent(), $historyList);

        $this->assertArrayHasKey(1, $openList);
        $this->assertArrayHasKey(1, $historyList);
        $this->assertSame(5, substr_count($openList[1], 'class="detail-visit-btn'));
        $this->assertSame(5, substr_count($historyList[1], 'class="detail-visit-btn'));

        $openSecondPage = $this->get(route('visits.queue', $filters + [
            'open_page' => 2,
            'history_page' => 1,
        ]));
        preg_match('/<ul id="open-visit-list"[^>]*>(.*?)<\/ul>/s', $openSecondPage->getContent(), $openSecondList);
        preg_match('/<ul id="history-visit-list"[^>]*>(.*?)<\/ul>/s', $openSecondPage->getContent(), $historyFirstList);
        $this->assertStringContainsString('Antrean uji 6', $openSecondList[1]);
        $this->assertStringNotContainsString('Riwayat uji 1', $historyFirstList[1]);

        $historySecondPage = $this->get(route('visits.queue', $filters + [
            'open_page' => 1,
            'history_page' => 2,
        ]));
        preg_match('/<ul id="open-visit-list"[^>]*>(.*?)<\/ul>/s', $historySecondPage->getContent(), $openFirstList);
        preg_match('/<ul id="history-visit-list"[^>]*>(.*?)<\/ul>/s', $historySecondPage->getContent(), $historySecondList);
        $this->assertStringNotContainsString('Antrean uji 6', $openFirstList[1]);
        $this->assertStringContainsString('Riwayat uji 1', $historySecondList[1]);
    }
}

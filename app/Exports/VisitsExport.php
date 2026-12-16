<?php

namespace App\Exports;

use App\Models\Visit;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class VisitsExport extends StringValueBinder implements WithCustomValueBinder, FromQuery, WithChunkReading, WithHeadings, WithMapping
{
    protected ?Carbon $from;

    protected ?Carbon $to;

    public function __construct(?Carbon $from = null, ?Carbon $to = null, private string $source = Visit::SOURCE_KIOSK, private bool $full = false)
    {
        $this->from = $from;
        $this->to = $to;
    }

    /**
     * Query visits for the selected source and date range.
     * Dicicil 500 baris per chunk agar export ribuan data tidak timeout di Vercel free.
     */
    public function query()
    {
        return Visit::with('employee')->where('source', $this->source)
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from->toDateString()))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to->toDateString()))
            ->orderBy('created_at', 'desc');
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function headings(): array
    {
        if (! $this->full) {
            return ['Tanggal', 'Instansi', 'Status', 'Check-in', 'Check-out'];
        }

        return [
            'Tanggal',
            'Nama Tamu',
            'Telepon',
            'No. Identitas',
            'Instansi',
            'Pegawai Tujuan',
            'Jenis Kunjungan',
            'Keperluan',
            'Status',
            'Check-in',
            'Check-out',
        ];
    }

    public function map($visit): array
    {
        if (! $this->full) {
            return [
                $visit->created_at?->format('d/m/Y H:i'),
                $visit->visitor_institution,
                strtoupper($visit->status),
                $visit->check_in_time?->format('d/m/Y H:i') ?? '-',
                $visit->check_out_time?->format('d/m/Y H:i') ?? '-',
            ];
        }

        return [
            $visit->created_at?->format('d/m/Y H:i'),
            $visit->visitor_name,
            $visit->visitor_phone,
            $visit->identity_number ?? '-',
            $visit->visitor_institution,
            $visit->employee?->name ?? $visit->person_to_meet ?? '-',
            match ($visit->visit_type) {
                Visit::TYPE_DELIVER => 'Pengantaran Surat',
                Visit::TYPE_MEETING_INVITATION => 'Undangan Rapat / Kegiatan',
                default => 'Kunjungan',
            },
            $visit->purpose,
            strtoupper($visit->status),
            $visit->check_in_time?->format('d/m/Y H:i') ?? '-',
            $visit->check_out_time?->format('d/m/Y H:i') ?? '-',
        ];
    }
}

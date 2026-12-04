<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Eskul;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SchedulesExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        public readonly ?int $eskulId = null,
    ) {}

    public function collection(): Enumerable
    {
        $query = Eskul::with('instruktur')->withCount(['students', 'schedules']);

        if ($this->eskulId) {
            $query->where('id', $this->eskulId);
        }

        return $query->orderByRaw('CASE WHEN day_of_week IS NULL THEN 8 ELSE day_of_week END')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Ekstrakurikuler / Senbud',
            'Tipe Kegiatan',
            'Instruktur Pengampu',
            'Hari Rutin Mingguan',
            'Jam Mulai',
            'Jam Selesai',
            'Ruangan / Lokasi',
            'Jumlah Anggota',
            'Total Pertemuan Tercatat',
        ];
    }

    public function map($eskul): array
    {
        static $counter = 0;
        $counter++;

        $startTime = $eskul->start_time ? substr((string) $eskul->start_time, 0, 5) : '-';
        $endTime = $eskul->end_time ? substr((string) $eskul->end_time, 0, 5) : '-';

        return [
            $counter,
            $eskul->name ?? '-',
            $eskul->type ?? 'ESKUL',
            $eskul->instruktur->name ?? 'Belum Ditugaskan',
            $eskul->day_of_week ? ('Setiap ' . $eskul->day_name) : 'Belum diatur',
            $startTime,
            $endTime,
            $eskul->location ?: 'Ruang Reguler',
            $eskul->students_count ?? 0,
            $eskul->schedules_count ?? 0,
        ];
    }

    public function title(): string
    {
        return 'Jadwal Rutin Eskul';
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF0077B6'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}

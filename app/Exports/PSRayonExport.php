<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PSRayonExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    /**
     * @param array<int> $rayonIds
     */
    public function __construct(
        public readonly array $rayonIds = [],
    ) {}

    public function collection(): Enumerable
    {
        $studentIds = Student::whereIn('rayon_id', $this->rayonIds)->pluck('id');

        return Attendance::with(['student.rayon', 'schedule.eskul', 'recordedBy'])
            ->whereIn('student_id', $studentIds)
            ->orderBy('schedule_id', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Rayon',
            'Eskul / Senbud',
            'Tanggal Kegiatan',
            'Waktu',
            'Status Kehadiran',
            'Keterangan',
            'Dicatat Oleh',
        ];
    }

    public function map($attendance): array
    {
        static $counter = 0;
        $counter++;

        return [
            $counter,
            $attendance->student->nis ?? '-',
            $attendance->student->name ?? '-',
            $attendance->student->rayon->name ?? '-',
            $attendance->schedule->eskul->name ?? '-',
            $attendance->schedule ? date('d/m/Y', strtotime($attendance->schedule->activity_date)) : '-',
            $attendance->schedule ? substr((string) $attendance->schedule->start_time, 0, 5) . ' - ' . substr((string) $attendance->schedule->end_time, 0, 5) : '-',
            $attendance->status,
            $attendance->notes ?? '-',
            $attendance->recordedBy->name ?? '-',
        ];
    }

    public function title(): string
    {
        return 'Rekap Presensi Rayon';
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0077B6'],
                ],
            ],
        ];
    }
}

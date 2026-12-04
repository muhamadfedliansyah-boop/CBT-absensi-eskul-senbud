<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KesiswaanTemplateExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    private string $activityDate;

    public function __construct(?string $activityDate = null)
    {
        $this->activityDate = $activityDate ?: Carbon::now('Asia/Jakarta')->toDateString();
    }

    public function headings(): array
    {
        return ['nis', 'nama_siswa', 'rayon', 'eskul_terdaftar', 'tanggal', 'status', 'keterangan'];
    }

    public function collection(): Enumerable
    {
        return Student::with(['rayon', 'eskuls'])
            ->orderBy('nis')
            ->get()
            ->map(function (Student $s) {
                return [
                    'nis' => $s->nis,
                    'nama_siswa' => $s->name,
                    'rayon' => $s->rayon->name ?? '-',
                    'eskul_terdaftar' => $s->eskuls->pluck('name')->implode(', '),
                    'tanggal' => $this->activityDate,
                    'status' => 'HADIR',
                    'keterangan' => '',
                ];
            });
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0077B6'],
                ],
            ],
        ];
    }
}

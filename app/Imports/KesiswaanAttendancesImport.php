<?php

declare(strict_types=1);

namespace App\Imports;

use App\Models\Eskul;
use App\Models\KesiswaanAttendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class KesiswaanAttendancesImport implements ToCollection, WithHeadingRow, SkipsOnError
{
    use Importable, SkipsErrors;

    private int $userId;
    private string $defaultDate;
    private ?int $defaultEskulId;
    private bool $applyAllIfDayMismatch;
    private int $importedCount = 0;
    private int $skippedCount = 0;
    private int $syncedSchedulesCount = 0;

    public function __construct(
        int $userId,
        ?string $defaultDate = null,
        ?int $defaultEskulId = null,
        bool $applyAllIfDayMismatch = true
    ) {
        $this->userId = $userId;
        $this->defaultDate = $defaultDate ?: Carbon::now('Asia/Jakarta')->toDateString();
        $this->defaultEskulId = $defaultEskulId;
        $this->applyAllIfDayMismatch = $applyAllIfDayMismatch;
    }

    /**
     * Kolom Excel yang didukung:
     * - nis (wajib)
     * - status (wajib: HADIR/H, SAKIT/S, IZIN/I, ALPA/A, DISPEN/D)
     * - tanggal / date (opsional, pakai tanggal filter bila kosong)
     * - eskul / cabang (opsional, otomatis deteksi cabang siswa bila kosong)
     * - keterangan / notes / catatan (opsional)
     */
    public function collection(Collection $rows): void
    {
        $eskulsByName = Eskul::all()->keyBy(fn(Eskul $e) => strtolower(trim($e->name)));

        foreach ($rows as $row) {
            $nis = trim((string) ($row['nis'] ?? $row['nis_siswa'] ?? ''));
            $rawStatus = strtoupper(trim((string) ($row['status'] ?? $row['kehadiran'] ?? '')));

            if ($nis === '' || $rawStatus === '') {
                $this->skippedCount++;
                continue;
            }

            $status = match ($rawStatus) {
                'H', 'HADIR', 'MASUK' => 'HADIR',
                'S', 'SAKIT' => 'SAKIT',
                'I', 'IZIN' => 'IZIN',
                'A', 'ALPA', 'ALPHA', 'TIDAK HADIR' => 'ALPA',
                'D', 'DISPEN', 'DISPENSASI' => 'DISPEN',
                default => null,
            };

            if (!$status) {
                $this->skippedCount++;
                continue;
            }

            $student = Student::where('nis', $nis)->first();
            if (!$student) {
                $this->skippedCount++;
                continue;
            }

            $dateValue = $row['tanggal'] ?? $row['date'] ?? null;
            $activityDate = $this->parseDateValue($dateValue) ?? $this->defaultDate;

            $eskulId = $this->defaultEskulId;
            $rawEskul = strtolower(trim((string) ($row['eskul'] ?? $row['cabang'] ?? $row['nama_eskul'] ?? '')));
            if ($rawEskul !== '') {
                if (isset($eskulsByName[$rawEskul])) {
                    $eskulId = $eskulsByName[$rawEskul]->id;
                } else {
                    foreach ($eskulsByName as $eName => $eModel) {
                        if (str_contains($eName, $rawEskul) || str_contains($rawEskul, $eName)) {
                            $eskulId = $eModel->id;
                            break;
                        }
                    }
                }
            }

            $notes = trim((string) ($row['keterangan'] ?? $row['notes'] ?? $row['catatan'] ?? ''));
            $scopeKey = $eskulId ? 'ESKUL_' . $eskulId : 'ALL';

            $baseline = KesiswaanAttendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'activity_date' => $activityDate,
                    'scope_key' => $scopeKey,
                ],
                [
                    'eskul_id' => $eskulId,
                    'status' => $status,
                    'notes' => $notes !== '' ? $notes : null,
                    'input_by' => $this->userId,
                ]
            );

            $synced = $baseline->syncToStudentSchedules($this->applyAllIfDayMismatch);
            $this->syncedSchedulesCount += count($synced);
            $this->importedCount++;
        }
    }

    private function parseDateValue(mixed $val): ?string
    {
        if ($val === null || $val === '') {
            return null;
        }
        try {
            if (is_numeric($val)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $val))->toDateString();
            }
            return Carbon::parse(str_replace('/', '-', trim((string) $val)))->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }

    public function getSyncedSchedulesCount(): int
    {
        return $this->syncedSchedulesCount;
    }
}

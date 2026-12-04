<?php

declare(strict_types=1);

namespace App\Imports;

use App\Models\Eskul;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\Importable;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class SchedulesImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use Importable, SkipsErrors;

    private int $importedCount = 0;
    private int $skippedCount = 0;

    /**
     * Expected Excel columns:
     * - eskul / nama_eskul / nama_kegiatan
     * - hari / day (Senin..Minggu) atau tanggal / activity_date (otomatis diambil harinya)
     * - jam_mulai / start_time
     * - jam_selesai / end_time
     * - ruangan / lokasi / location
     */
    public function model(array $row): Model|array|null
    {
        $eskulRef = trim((string) ($row['nama_ekstrakurikuler_senbud'] ?? $row['nama_eskul'] ?? $row['eskul'] ?? $row['nama_kegiatan'] ?? $row['nama'] ?? ''));
        $rawDay = $row['hari_rutin'] ?? $row['hari'] ?? $row['day'] ?? $row['day_of_week'] ?? null;
        $rawDate = $row['tanggal_kegiatan_yyyymmdd'] ?? $row['tanggal_kegiatan'] ?? $row['tanggal'] ?? $row['activity_date'] ?? $row['date'] ?? null;
        $rawStart = $row['jam_mulai'] ?? $row['start_time'] ?? '15:00';
        $rawEnd = $row['jam_selesai'] ?? $row['end_time'] ?? '17:00';
        $location = trim((string) ($row['ruangan_lokasi'] ?? $row['ruangan'] ?? $row['lokasi'] ?? $row['location'] ?? $row['room_number'] ?? 'Ruang Reguler'));

        if (empty($eskulRef) || (empty($rawDay) && empty($rawDate))) {
            $this->skippedCount++;
            return null;
        }

        // 1. Resolve Eskul
        $eskul = Eskul::where('name', $eskulRef)->first()
            ?? Eskul::where('name', 'like', "%{$eskulRef}%")->first();

        if (!$eskul) {
            $this->skippedCount++;
            return null;
        }

        // 2. Resolve day_of_week (1=Senin .. 7=Minggu) from hari or tanggal
        $dayOfWeek = Eskul::parseDayNumber($rawDay);
        if (!$dayOfWeek && !empty($rawDate)) {
            try {
                if (is_numeric($rawDate)) {
                    $dayOfWeek = Carbon::instance(ExcelDate::excelToDateTimeObject($rawDate))->dayOfWeekIso;
                } else {
                    $dayOfWeek = Carbon::parse(trim((string) $rawDate))->dayOfWeekIso;
                }
            } catch (\Exception) {
                $dayOfWeek = null;
            }
        }

        if (!$dayOfWeek) {
            $this->skippedCount++;
            return null;
        }

        // 3. Parse Times
        $startTime = '15:00';
        $endTime = '17:00';
        try {
            $startTime = is_numeric($rawStart)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($rawStart))->format('H:i')
                : (date('H:i', strtotime((string) $rawStart)) ?: '15:00');

            $endTime = is_numeric($rawEnd)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($rawEnd))->format('H:i')
                : (date('H:i', strtotime((string) $rawEnd)) ?: '17:00');
        } catch (\Exception) {
            $startTime = '15:00';
            $endTime = '17:00';
        }

        $eskul->update([
            'day_of_week' => $dayOfWeek,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'location' => $location ?: 'Ruang Reguler',
        ]);
        $eskul->ensureTodaySchedule();

        $this->importedCount++;
        return null;
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }
}

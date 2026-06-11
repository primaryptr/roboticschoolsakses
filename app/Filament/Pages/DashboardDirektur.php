<?php
namespace App\Filament\Pages;

use App\Models\EnrollmentKelas;
use App\Models\ProgramKursus;
use App\Models\Sertifikat;
use App\Models\Siswa;
use Filament\Pages\Page;

class DashboardDirektur extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Dashboard Direktur';
    protected static ?string $title = 'Dashboard Direktur';
    protected static string $view = 'filament.pages.dashboard-direktur';

    public ?string $filterProgram = null;
    public ?string $filterPeriode = null;

    public function getStats(): array
    {
        return [
            'total_siswa_aktif' => Siswa::count(),
            'total_program' => ProgramKursus::where('status_tampil', true)->count(),
            'total_sertifikat' => Sertifikat::count(),
            'total_enrollment' => EnrollmentKelas::count(),
        ];
    }

    public function getRekapProgram()
    {
        return ProgramKursus::withCount([
            'batch as total_kelas' => fn($q) => $q->whereHas('kelas'),
        ])->get()->map(function ($program) {
            $totalSiswa = EnrollmentKelas::whereHas('kelas.batch', fn($q) =>
                $q->where('program_id', $program->id)
            )->count();

            $totalLulus = Sertifikat::whereHas('kelas.batch', fn($q) =>
                $q->where('program_id', $program->id)
            )->count();

            return [
                'nama_program' => $program->nama_program,
                'total_siswa' => $totalSiswa,
                'total_lulus' => $totalLulus,
                'tingkat_kelulusan' => $totalSiswa > 0
                    ? round(($totalLulus / $totalSiswa) * 100, 1)
                    : 0,
            ];
        });
    }
}
<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class MahasiswaExport implements FromCollection
{
    private array $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $mahasiswa = Mahasiswa::query()
            ->when(
                !empty($this->filters['kode_kelas']),
                fn($query) => $query->where(
                    'kode_kelas',
                    $this->filters['kode_kelas']
                )
            )
            ->when(
                !empty($this->filters['kode_prodi']),
                fn($query) => $query->where(
                    'kode_prodi',
                    $this->filters['kode_prodi']
                )
            )
            ->get();

        $mahasiswaReport = collect();

        if (($this->filters['status'] ?? null) === 'Belum Registrasi') {
            $mahasiswaReport = $mahasiswa->filter(function ($item) {
                return $item->registrasi()->count() <= 0
                    && $item->registrasi_anggota()->count() <= 0;
            });
        }

        if (($this->filters['status'] ?? null) === 'Sudah Registrasi') {
            $mahasiswaReport = $mahasiswa->filter(function ($item) {
                return $item->registrasi()->count() > 0
                    || $item->registrasi_anggota()->count() > 0;
            });
        }

        return $mahasiswaReport->values();
    }
}

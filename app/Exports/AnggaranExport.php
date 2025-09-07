<?php

namespace App\Exports;

use App\Models\Proker;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AnggaranExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $masa_bakti;
    protected $jenis_dana;

    public function __construct($masa_bakti = null, $jenis_dana = null)
    {
        $this->masa_bakti = $masa_bakti;
        $this->jenis_dana = $jenis_dana;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Proker::with('user')->where('status', 'disetujui');

        if ($this->masa_bakti) {
            $query->where('masa_bakti_id', $this->masa_bakti);
        }
        if ($this->jenis_dana) {
            $query->where('sumber_dana', $this->jenis_dana);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Proker',
            'HMP',
            'Jenis Dana',
            'Jumlah (Rp)'
        ];
    }

    public function map($proker): array
    {
        static $no = 1;
        $jumlah = $proker->sumber_dana == 'mandiri'
            ? $proker->jumlah_mandiri
            : $proker->jumlah_lembaga;

        return [
            $no++,
            $proker->nama_proker,
            $proker->user->name ?? '-',
            ucfirst($proker->sumber_dana),
            'Rp ' . number_format($jumlah, 0, ',', '.')
        ];
    }
}

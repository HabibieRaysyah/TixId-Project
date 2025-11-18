<?php

namespace App\Exports;

use App\Models\Cinema;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Storage;

class CinemaExport implements FromCollection , WithMapping, WithHeadings
{
    private $rowNumber=0;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Cinema::all();
    }

    public function headings(): array{
        return['No','Nama Bioskop','Lokasi'];
    }

    public function map($Cinema): array{
        return[
            ++$this->rowNumber,
            $Cinema->name,
            $Cinema->location,
        ];
    }
}

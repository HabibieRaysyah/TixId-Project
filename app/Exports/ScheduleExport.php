<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ScheduleExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();
    }

    public function headings(): array{
        return['No', 'Nama Bioskop', 'Nama Film', 'Jam', 'Price'];
    }

    public function map($schedule): array{
        return [
            ++$this->rowNumber,
            $schedule->cinema->name,
            $schedule->movie->title,
            $schedule->hours,
            number_format($schedule->price,0,'.',',')
        ];
    }
}

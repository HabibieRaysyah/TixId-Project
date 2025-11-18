<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return User::whereIn('role',['admin','staff'])->get();
    }

    public function headings(): array {
        return ['No','Nama','Email','Role','Tanggal Bergabung'];
    }
    public function map($user): array {
        return [
            ++$this->rowNumber,
            $user->name,
            $user->email,
            $user->role,
            Carbon::parse($user->created_at)->format('d'). "-" . Carbon::parse($user->created_at)->format('m'). "-" . Carbon::parse($user->created_at)->format("Y")
        ];
    }
}

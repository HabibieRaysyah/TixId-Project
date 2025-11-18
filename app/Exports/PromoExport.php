<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection; //Default
use Maatwebsite\Excel\Concerns\WithHeadings; //Menggunakan Header
use Maatwebsite\Excel\Concerns\WithMapping; //Menggunakan Function Map

class PromoExport implements FromCollection,WithHeadings,WithMapping
{
    private $rowNumber= 0;
    /**
     * @return \Illuminate\Support\Collection
     */
    // menentukan atau mengambil data yang akan diexport pada excel.
    public function collection()
    {
        return Promo::all();
    }
    // menentukan nama-nama column header pada excel nantinya
    public function headings():array {
        return ['No','Kode Promo','Total Potongan'];
    }
    // menentukan data yang dikirim pada columncolumn excel, pada method ini diperbolehkan menulis logika
    // php apapun yang relefan
    public function map($promo):array {
        $jumlah = '';
        if($promo->type== 'rupiah'){
            $jumlah= 'Rp.'.$promo->discount;
        }else{
            $jumlah=$promo->discount.'%';
        }
        return [
            ++$this->rowNumber,
            $promo->promo_code,
            $jumlah,
        ];
    }
}

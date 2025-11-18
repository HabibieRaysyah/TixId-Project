<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mengaktifkan sofdeletes : menghapus tanpa benar2 hilang di db
    use SoftDeletes;
    // mendaftarkan column-column selain yang bawaanya, selain id dan timestapmts softdeletes, agar dapat di isi datanya ke column
    protected $fillable= ['name','location'];
    //mendefinisikan relasi , one to many ( cinema ke shcedule)
    // many di schedule , jd nama fungsi jamak(S)
    public function schedules(){
        // panggiil jenis relasi
        return $this->hasMany(Schedule::class);

    }
}

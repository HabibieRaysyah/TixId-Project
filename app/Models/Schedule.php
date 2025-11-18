<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            // agar format data yang disimpan array bukan json
            'hours' => 'array'
        ];
    }
    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    public function cinema()
    {
        // karena schedule ada FK cinema_id deifinisikan dnegan : belongsTo
        // jika foregn key tidak diisi dengan sentandar maka harus di definisikan seperti ini
        // return $this->belongsTo(Cinema::class, 'tablenyaapa?','id');
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}

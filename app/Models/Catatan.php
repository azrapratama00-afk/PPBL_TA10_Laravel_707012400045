<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';

    public $timestamps = true;

    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'kategori'
    ];
}

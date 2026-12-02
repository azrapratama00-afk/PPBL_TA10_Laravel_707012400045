<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'tanggal',
        'kategori'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shu extends Model
{
    use HasFactory;

    protected $table = 'tbl_shu';

    protected $fillable = [
        'cc',
        'nama',
        'shuaktif',
        'bungarela',
        'retbu',
        'total',
        'tahun',
    ];
}

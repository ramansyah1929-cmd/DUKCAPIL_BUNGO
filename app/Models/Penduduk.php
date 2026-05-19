<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
  protected $fillable = [
    'jumlah_penduduk',
    'laki_laki',
    'perempuan',
    'sumber'
];
}
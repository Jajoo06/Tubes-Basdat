<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\User;

class BuatLaporan extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'buatlaporan';
    protected $table = 'buatlaporan';

    protected $fillable = [
        'user_id',   
        'admin_id',
        'nama',
        'email',
        'notelp',
        'date',
        'time',
        'polres',
        'alamat',
        'foto',
        'deskripsi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

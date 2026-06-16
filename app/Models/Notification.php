<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Notification extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'notifications';
        protected $fillable = [
        'user_id',
        'laporan_id',
        'title',
        'message',
        'is_read'
    ];

    public function laporan()
    {
        return $this->belongsTo(BuatLaporan::class, 'laporan_id');
    }

}

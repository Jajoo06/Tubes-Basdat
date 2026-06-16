<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class BeritaLike extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'berita_likes';

    protected $fillable = [
        'berita_id',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}

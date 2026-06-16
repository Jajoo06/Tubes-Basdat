<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
    {
        $beritas = Berita::all();

foreach ($beritas as $berita) {
    $berita->likes_count = $berita->likes()->count();
    $berita->comments_count = $berita->comments()->count();
}

        return view('home', compact('beritas'));
    }
}

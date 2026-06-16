<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
        'feedback' => 'required',
        'laporan_id' => 'required',
        ]);

        Feedback::create([
            'user_id' => Auth::id(), 
            'laporan_id' => $request->laporan_id,
            'nama' => Auth::user()->name,
            'email' => Auth::user()->email,
            'deskripsi' => $request->feedback,
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil dikirim');
    }

    public function index()
    {
        $feedbacks = Feedback::latest()->get();
        return view('admin.feedback.index', compact('feedbacks'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function diagnose()
    {
        $gejalas = Gejala::orderBy('kode', 'asc')->get();

        return view('diagnose.index', compact('gejalas'));
    }

    public function history()
    {
        $diagnosas = Diagnosa::with('penyakit')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('history.index', compact('diagnosas'));
    }
}

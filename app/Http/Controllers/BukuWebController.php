<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class BukuWebController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderBy('judul')->get();
        return view('buku.index', compact('bukus'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Anggota;

class AnggotaWebController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        return view('anggota.index', compact('anggotas'));
    }
}
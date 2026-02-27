<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        return view('welcome', [
        'judul' => 'Tentang Kami',
        'hari' => 'Hari ke-5',
        'nama' => 'Farrel Dwi Irawan'
    ]);
    }
}

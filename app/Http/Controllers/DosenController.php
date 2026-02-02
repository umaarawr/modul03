<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = [
            'nama' => 'M. Husni Syahbani',
            'nip' => '198604202023211023',
            'mata_kuliah' => 'Pemrograman Web 2',
            'email' => 'husni@unsri.ac.id',
            'nama_mahasiswa' => 'Siti sugiarti umaroh'
        ];

        return view('dosen.index', $dosen);
    }
}

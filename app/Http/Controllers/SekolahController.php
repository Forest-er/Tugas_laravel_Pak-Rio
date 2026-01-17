<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function show($id)
    {
        $daftarSekolah = [
            1 => [
                'nama' => 'SMK Informatika Utama',
                'alamat' => 'Jl. Digital No. 1, Jakarta',
                'akreditasi' => 'A'
            ],
            2 => [
                'nama' => 'SMK Teknologi Maju',
                'alamat' => 'Jl. Inovasi No. 10, Bandung',
                'akreditasi' => 'B'
            ]
        ];
        $sekolah = $daftarSekolah[$id] ?? null;

        if (!$sekolah) {
            abort(404, 'Profil Sekolah Tidak Ditemukan');
        }
        
        return view('profil_sekolah', compact('sekolah'));
    }
}

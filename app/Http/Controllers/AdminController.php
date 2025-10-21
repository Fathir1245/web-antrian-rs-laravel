<?php

namespace App\Http\Controllers;

use App\Models\{User, Poli, DokterDetail, Pendaftaran, Antrian};

class AdminController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'total_user' => User::count(),
            'total_poli' => Poli::count(),
            'total_dokter' => DokterDetail::count(),
            'total_pendaftaran' => Pendaftaran::count(),
            'total_antrian' => Antrian::count(),
        ]);
    }

    public function listAntrian()
    {
        return response()->json(Antrian::with('pendaftaran.user', 'pendaftaran.dokter')->get());
    }
}

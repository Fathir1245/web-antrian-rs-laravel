<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index()
    {
        return response()->json(Antrian::with('pendaftaran')->get());
    }

    public function panggil($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update([
            'status' => 'dipanggil',
            'waktu_panggil' => now(),
        ]);
        return response()->json(['message' => 'Pasien dipanggil', 'antrian' => $antrian]);
    }

    public function selesai($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'selesai']);
        return response()->json(['message' => 'Pemeriksaan selesai']);
    }

    public function batal($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => 'batal']);
        return response()->json(['message' => 'Antrian dibatalkan']);
    }
}

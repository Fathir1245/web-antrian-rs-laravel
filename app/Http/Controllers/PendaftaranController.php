<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PendaftaranController extends Controller
{
    public function index()
    {
        return response()->json(Pendaftaran::with('user', 'dokter', 'poli', 'antrian')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_dokter' => 'required|exists:dokter_detail,id_dokter',
            'id_poli' => 'required|exists:poli,id_poli',
            'keluhan' => 'nullable|string|max:255',
        ]);

        $data['tanggal_daftar'] = Carbon::now();
        $data['status'] = 'menunggu';
        $pendaftaran = Pendaftaran::create($data);

        // Generate nomor antrian otomatis
        $nomor = Antrian::whereDate('created_at', Carbon::today())->count() + 1;
        $antrian = Antrian::create([
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status' => 'menunggu'
        ]);

        return response()->json([
            'message' => 'Pendaftaran berhasil',
            'pendaftaran' => $pendaftaran,
            'antrian' => $antrian,
            'nomor_antrian' => $nomor
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Pendaftaran::with('user', 'dokter', 'poli', 'antrian')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update($request->all());
        return response()->json($pendaftaran);
    }

    public function destroy($id)
    {
        Pendaftaran::destroy($id);
        return response()->json(['message' => 'Pendaftaran dihapus']);
    }
}

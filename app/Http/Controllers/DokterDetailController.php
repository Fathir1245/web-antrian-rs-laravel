<?php

namespace App\Http\Controllers;

use App\Models\DokterDetail;
use Illuminate\Http\Request;

class DokterDetailController extends Controller
{
    public function index()
    {
        return response()->json(DokterDetail::with('poli', 'user')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_dokter' => 'required|exists:users,id_user',
            'id_poli' => 'required|exists:poli,id_poli',
            'spesialisasi' => 'nullable|string|max:100',
            'jadwal_praktik' => 'nullable|string|max:255',
        ]);

        $dokter = DokterDetail::create($data);
        return response()->json($dokter, 201);
    }

    public function show($id)
    {
        return response()->json(DokterDetail::with('poli', 'user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $dokter = DokterDetail::findOrFail($id);
        $dokter->update($request->all());
        return response()->json($dokter);
    }

    public function destroy($id)
    {
        DokterDetail::destroy($id);
        return response()->json(['message' => 'Data dokter dihapus']);
    }
}

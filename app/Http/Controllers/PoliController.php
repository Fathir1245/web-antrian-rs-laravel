<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    public function index() {
        return response()->json(Poli::all());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama_poli' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);
        $poli = Poli::create($data);
        return response()->json($poli, 201);
    }

    public function show($id) {
        return response()->json(Poli::findOrFail($id));
    }

    public function update(Request $request, $id) {
        $poli = Poli::findOrFail($id);
        $poli->update($request->all());
        return response()->json($poli);
    }

    public function destroy($id) {
        Poli::destroy($id);
        return response()->json(['message' => 'Poli deleted']);
    }
}

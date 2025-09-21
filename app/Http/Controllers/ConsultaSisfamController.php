<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ConsultaSisfam;
use Illuminate\Http\Request;

class ConsultaSisfamController extends Controller
{
    public function index()
    {
        $consultasSisfam = ConsultaSisfam::latest('criacao')->take(50)->get();

        return view('consultas.consultas_sisfam', compact('consultasSisfam'));
    }

    public function updateCampo(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:consultas_sisfam,id',
            'campo' => 'required|string|in:total_registros',
            'valor' => 'nullable|string',
        ]);

        $consulta = ConsultaSisfam::findOrFail($request->id);
        $campo = $request->campo;

        $consulta->$campo = $request->valor;
        $consulta->save();

        return response()->json(['success' => true, 'valor' => $consulta->$campo]);

    }
}

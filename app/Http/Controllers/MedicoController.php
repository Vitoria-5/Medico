<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::all();
        return response()->json($medicos);
    }
    
    public function store(Request $request)
    {
       $medicos = Medico::create($medico);

        return response()->json($medicos);
    }

    public function update(Request $request, $id)
    {
        $medicos = Medico::update($id);

        if (!$medicos) {
            return response()->json(['Cadastro Atualizado']);
        }

        $medico->update();

        return response()->json($medicos);
    }

    public function delete($id)
    {
        $medicos = Medico::delete($id);

        if (!$medicos) {
            return response()->json(['Usuário deletado']);
        }

        $medico->delete();

        return response()->json(['Usuário deletado com successo']);
    }
}

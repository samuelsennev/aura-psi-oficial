<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home(){
        $pacientes = Paciente::with(['sessoes', 'pagamentos', 'frequencias', 'automatizado'])->where('user_id', '=', Auth::id())->get()->all();

        return Inertia::render('Home', [
            'pacientes' => $pacientes
        ]);
    }

    public function pacientes(){
        $pacientes = Paciente::all()->where('user_id', '=', Auth::id());

        return Inertia::render('Ferramentas/Pacientes/Index', [
            'pacientes' => $pacientes
        ]);
    }

    public function paciente($id){
        $paciente = Paciente::with(['sessoes', 'pagamentos', 'automatizado'])->where('id', '=', $id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        return Inertia::render('Ferramentas/Pacientes/Paciente', [
            'paciente' => $paciente,
        ]);
    }
}

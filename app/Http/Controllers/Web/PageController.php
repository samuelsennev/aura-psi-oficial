<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Controller;
use App\Models\Compromisso;
use App\Models\FinanceiroEntrada;
use App\Models\FinanceiroSaida;
use App\Models\Paciente;
use App\Models\Psychologist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home(){
        $pacientes = Paciente::all()->where('user_id', '=', Auth::id());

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
        $paciente = Paciente::with(['anotacoes', 'sessoes'])->where('id', '=', $id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        return Inertia::render('Ferramentas/Pacientes/Paciente', [
            'paciente' => $paciente,
        ]);
    }

    public function sessao($id_paciente, $id_sessao){
        $paciente = Paciente::where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        $sessao = $paciente->sessoes->where('id', '=', $id_sessao)->first();

        if(!$sessao){
            return redirect()->route('web.paciente', ['id_paciente' => $id_paciente]);
        }

        $sessao->anotacoes;

        return Inertia::render('Ferramentas/Pacientes/Sessao', [
            'id_paciente' => $id_paciente,
            'sessao' => $sessao,
        ]);
    }

    public function psychologists(){
        $psychologists = Psychologist::all();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'psychologists' => $psychologists,
        ]);
    }
}

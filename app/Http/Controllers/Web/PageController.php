<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Controller;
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
        return Inertia::render('Home');
    }

    // public function store(){
    //     return Inertia::render('Ferramentas/Store');
    // }

    // public function minhasFerramentas(){
    //     return Inertia::render('Ferramentas/MinhasFerramentas');
    // }

    public function agenda(){
        return Inertia::render('Ferramentas/Agenda/Index');
    }

    public function pacientes(){
        $pacientes = Paciente::all()->where('user_id', '=', Auth::id());

        return Inertia::render('Ferramentas/Pacientes/Index', [
            'pacientes' => $pacientes
        ]);
    }

    public function paciente($id){
        $paciente = Paciente::with('anotacoes')->where('id', '=', $id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        return Inertia::render('Ferramentas/Pacientes/Paciente', [
            'paciente' => $paciente
        ]);
    }

    public function financeiro(){
        $entradas = FinanceiroEntrada::all()->where('user_id', '=', Auth::id());
        $saidas = FinanceiroSaida::all()->where('user_id', '=', Auth::id());

        return Inertia::render('Ferramentas/Financeiro/Index', [
            'entradas' => $entradas,
            'saidas' => $saidas,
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

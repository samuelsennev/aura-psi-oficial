<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Psychologist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home(){
        return Inertia::render('Home');
    }

    public function agenda(){
        return Inertia::render('Ferramentas/Agenda/Index');
    }

    public function pacientes(){
        return Inertia::render('Ferramentas/Pacientes/Index');
    }

    public function paciente($id){
        return Inertia::render('Ferramentas/Pacientes/Paciente');
    }

    public function financeiro(){
        return Inertia::render('Ferramentas/Financeiro/Index');
    }

    public function psychologists(){
        $psychologists = Psychologist::all();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'psychologists' => $psychologists,
        ]);
    }

    // static function pys(){
    //     $psychologists = Psychologist::all();

    //     return Inertia::render('Welcome', [
    //         'canLogin' => Route::has('login'),
    //         'canRegister' => Route::has('register'),
    //         'psychologists' => $psychologists,
    //     ]);
    // }

    // public function psychologistPage($crp){
    //     $psy = Psychologist::where('crp', '=', $crp)->first();

    //     if ($psy) {
    //         return Inertia::render('PsychologistPage', [
    //             // 'canLogin' => false,
    //             // 'canRegister' => false,
    //             'psy' => $psy
    //         ]);
    //     } else {
    //         return PageController::home();
    //     }
    // }
}

<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\TranscriptionRequest;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home(){
        return Inertia::render('Home');
    }

    public function resumos(){
        $transcricoes = TranscriptionRequest::where('user_id', '=', Auth::id())->get();

        return Inertia::render('ResumosDeCaso', [
            'transcricoes' => $transcricoes
        ]);
    }

    public function sobre(){
        return Inertia::render('Sobre');
    }
}

<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Psychologist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class PageController extends Controller
{
    static function home(){
        $psychologists = Psychologist::all();

        return Inertia::render('Welcome', [
            // 'canLogin' => Route::has('login'),
            // 'canRegister' => Route::has('register'),
            'canLogin' => false,
            'canRegister' => false,
            'psychologists' => $psychologists,
        ]);
    }

    public function psychologistPage($crp){
        $psy = Psychologist::where('crp', '=', $crp)->first();

        if ($psy) {
            return Inertia::render('PsychologistPage', [
                // 'canLogin' => false,
                // 'canRegister' => false,
                'psy' => $psy
            ]);
        } else {
            return PageController::home();
        }
    }
}

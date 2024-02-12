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

        foreach ($psychologists as $psychologist) {
            $psychologist->approach = $psychologist->approach_formatted();
        }

        return Inertia::render('Welcome', [
            // 'canLogin' => Route::has('login'),
            // 'canRegister' => Route::has('register'),
            'canLogin' => false,
            'canRegister' => false,
            'psychologists' => $psychologists,
        ]);
    }

    public function psychologistPage(Psychologist $psy){
        if ($psy->exists) {
            switch ($psy->approach) {
                case 1:
                    $psy->approach = 'Comportamental';
                    break;
                case 2:
                    $psy->approach = 'Psicanálise';
                    break;
                case 3:
                    $psy->approach = 'Cognitivo';
            }

            return Inertia::render('PsychologistPage', [
                'canLogin' => false,
                'canRegister' => false,
                'psy' => $psy
            ]);
        } else {
            return PageController::home();
        }
    }
}

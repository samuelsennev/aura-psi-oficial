<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Interessado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'phone' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $interessado = Interessado::create($request->all());

        return response()->json([
            'success' => 'Obrigado por querer fazer parte da Aura!'
        ]);
    }
}

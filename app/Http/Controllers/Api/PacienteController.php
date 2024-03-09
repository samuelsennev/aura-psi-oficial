<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'data_nascimento' => ['required', 'string', 'max:10'],
            'cpf' => ['required', 'string', 'max:14'],
            'estado_civil' => ['required', 'string'],
            'cidade' => ['required', 'string'],
            'estado' => ['required', 'string'],
            'celular' => ['required', 'string'],
            'profissao' => ['required', 'string'],
            'nivel_escolaridade' => ['required', 'string'],
        ])->errors();

        if(!count($errors) > 0){
            $paciente = new Paciente();
            $paciente->nome = $request->input('nome');
            $paciente->data_nascimento = $request->input('data_nascimento');
            $paciente->cpf = $request->input('cpf');
            $paciente->estado_civil = $request->input('estado_civil');
            $paciente->cidade = $request->input('cidade');
            $paciente->estado = $request->input('estado');
            $paciente->celular = $request->input('celular');
            $paciente->profissao = $request->input('profissao');
            $paciente->nivel_escolaridade = $request->input('nivel_escolaridade');
            $paciente->save();

            return response()->json([
                'message' => 'Paciente Adicionado com sucesso!',
                'status' => 'success',
                'novo_paciente' => $paciente
            ], 200);
        } else {
            return response()->json([
                'errors' => $errors
            ], 200);
        }
    }
}

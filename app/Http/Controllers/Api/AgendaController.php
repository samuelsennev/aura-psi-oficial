<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compromisso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AgendaController extends Controller
{
    public function storeCompromisso(Request $request)
    {
        $errors = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'data_inicio' => 'required|string',
            'data_termino' => 'required|string',
            'horario_inicio' => 'required|numeric',
            'horario_termino' => 'required|numeric',
            'cor' => 'required|string',
            'recorrencia' => 'required|numeric',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $compromisso = new Compromisso();
        $compromisso->user_id = Auth::id();
        $compromisso->titulo = $request->input('titulo');

        // Transforme a data de início e término em um formato de data válido
        $exploded_data_inicio = explode('/', $request->input('data_inicio'));
        $data_inicio_reversed = array_reverse($exploded_data_inicio);
        $data_inicio = implode('-', $data_inicio_reversed);

        $exploded_data_termino = explode('/', $request->input('data_termino'));
        $data_termino_reversed = array_reverse($exploded_data_termino);
        $data_termino = implode('-', $data_termino_reversed);

        $compromisso->data_inicio = date($data_inicio);
        $compromisso->data_termino = date($data_termino);
        $compromisso->horario_inicio = $request->input('horario_inicio');
        $compromisso->horario_termino = $request->input('horario_termino');
        $compromisso->cor = $request->input('cor');
        $compromisso->recorrencia = $request->input('recorrencia');
        $compromisso->save();

        return response()->json([
            'message' => 'Compromisso criado com sucesso!',
            'status' => 'success',
            'compromisso_adicionado' => $compromisso
        ], 201);
    }

    public function updateCompromisso(Request $request, $id_compromisso)
    {
        // $compromisso = Compromisso::find($id_compromisso);

        // if(!$compromisso){
        //     return response()->json([
        //         'message' => 'Compromisso não encontrado!',
        //         'status' => 'error'
        //     ], 404);
        // }

        // $errors = Validator::make($request->all(), [
        //     'titulo' => 'required|string',
        //     'data_inicio' => 'required|string',
        //     'data_termino' => 'required|string',
        //     'horario_inicio' => 'required|string',
        //     'horario_termino' => 'required|string',
        //     'cor' => 'required|string',
        //     'recorrencia' => 'required|string',
        // ])->errors();

        // if(count($errors) > 0){
        //     return response()->json([
        //         'errors' => $errors
        //     ], 200);
        // }

        // $compromisso->titulo = $request->input('titulo');
        // $compromisso->data_inicio = $request->input('data_inicio');
        // $compromisso->data_termino = $request->input('data_termino');
        // $compromisso->horario_inicio = $request->input('horario_inicio');
        // $compromisso->horario_termino = $request->input('horario_termino');
        // $compromisso->cor = $request->input('cor');
        // $compromisso->recorrencia = $request->input('recorrencia');
        // $compromisso->save();

        // return response()->json([
        //     'message' => 'Compromisso atualizado com sucesso!',
        //     'status' => 'success',
        //     'compromisso' => $compromisso
        // ], 200);
    }

    public function deleteCompromisso($id_compromisso)
    {
        // $compromisso = Compromisso::find($id_compromisso);

        // if(!$compromisso){
        //     return response()->json([
        //         'message' => 'Compromisso não encontrado!',
        //         'status' => 'error'
        //     ], 404);
        // }

        // $compromisso->delete();

        // return response()->json([
        //     'message' => 'Compromisso excluído com sucesso!',
        //     'status' => 'success'
        // ], 200);
    }
}

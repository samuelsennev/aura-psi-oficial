<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compromisso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;

class AgendaController extends Controller
{
    public function getCompromisso($id_compromisso)
    {
        $compromisso = Compromisso::find($id_compromisso);

        if(!$compromisso){
            return response()->json([
                'message' => 'Compromisso não encontrado!',
                'status' => 'error'
            ], 404);
        }

        return response()->json([
            'compromisso' => $compromisso,
            'status' => 'success'
        ], 200);
    }

    public function storeCompromisso(Request $request)
    {
        $errors = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'data_inicio' => 'required|string',
            // 'data_termino' => 'required|string',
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

        // Transforme a data de início e término em um formato de data válido
        $exploded_data_inicio = explode('/', $request->input('data_inicio'));
        $data_inicio_reversed = array_reverse($exploded_data_inicio);
        $data_inicio = implode('-', $data_inicio_reversed);

        // $exploded_data_termino = explode('/', $request->input('data_termino'));
        // $data_termino_reversed = array_reverse($exploded_data_termino);
        // $data_termino = implode('-', $data_termino_reversed);

        // Verificar se existe algum compromisso criado que tenha horario_inicio maior que request->horario_inicio e horario_termino menor que request->horario_termino
        $compromisso_existente = Compromisso::where('data_inicio', '=', $data_inicio)
            ->where('horario_inicio', '>=', $request->input('horario_inicio'))
            ->where('horario_termino', '<=', $request->input('horario_termino'))
            ->first();

        if($compromisso_existente){
            return response()->json([
                'errors' => [
                    'data_inicio' => 'Já existe um compromisso cadastrado para a data informado!',
                    // 'data_termino' => 'Já existe um compromisso cadastrado para a data informado!',
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        }

        // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
        $horarios_inicio = Compromisso::all()->where('data_inicio', '=', $data_inicio)->pluck('horario_inicio')->toArray();
        $horarios_termino = Compromisso::all()->where('data_inicio', '=', $data_inicio)->pluck('horario_termino')->toArray();

        if(in_array($request->input('horario_inicio'), $horarios_inicio)){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        } else if(in_array($request->input('horario_termino'), $horarios_termino)){
            return response()->json([
                'errors' => [
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        }

        // // Verificar se a data de início é maior que a data de término
        // if(strtotime($data_inicio) > strtotime($data_termino)){
        //     return response()->json([
        //         'errors' => [
        //             'data_inicio' => 'A data de início não pode ser maior que a data de término!',
        //             'data_termino' => 'A data de término não pode ser menor que a data de início!'
        //         ],
        //         'status' => 'error'
        //     ], 200);
        // }

        // Verificar se a hora de início é maior que a hora de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio > $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser maior que o horário de término!',
                    'horario_termino' => 'O horário de término não pode ser menor que o horário de início!'
                ],
                'status' => 'error'
            ], 200);
        } elseif($horario_inicio == $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser igual ao horário de término!',
                    'horario_termino' => 'O horário de término não pode ser igual ao horário de início!'
                ],
                'status' => 'error'
            ], 200);
        }

        $compromisso = new Compromisso();
        $compromisso->user_id = Auth::id();
        $compromisso->titulo = $request->input('titulo');
        $compromisso->data_inicio = date($data_inicio);
        $compromisso->data_termino = date($data_inicio);
        $compromisso->horario_inicio = $horario_inicio;
        $compromisso->horario_termino = $horario_termino;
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
        $compromisso = Compromisso::find($id_compromisso);

        if(!$compromisso){
            return response()->json([
                'message' => 'Compromisso não encontrado!',
                'status' => 'error'
            ], 404);
        }

        $errors = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'data_inicio' => 'required|string',
            // 'data_termino' => 'required|string',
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

        // Transforme a data de início e término em um formato de data válido
        $exploded_data_inicio = explode('/', $request->input('data_inicio'));
        $data_inicio_reversed = array_reverse($exploded_data_inicio);
        $data_inicio = implode('-', $data_inicio_reversed);

        // $exploded_data_termino = explode('/', $request->input('data_termino'));
        // $data_termino_reversed = array_reverse($exploded_data_termino);
        // $data_termino = implode('-', $data_termino_reversed);

        // Verificar se existe algum compromisso criado que tenha horario_inicio maior que request->horario_inicio e horario_termino menor que request->horario_termino
        $compromisso_existente = Compromisso::where('id', '!=', $id_compromisso)
            ->where('data_inicio', '=', $data_inicio)
            ->where('horario_inicio', '>=', $request->input('horario_inicio'))
            ->where('horario_termino', '<=', $request->input('horario_termino'))
            ->first();

        if($compromisso_existente){
            return response()->json([
                'errors' => [
                    'data_inicio' => 'Já existe um compromisso cadastrado para a data informado!',
                    'data_termino' => 'Já existe um compromisso cadastrado para a data informado!',
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        }

        // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
        $horarios_inicio = Compromisso::all()->where('id', '!=', $id_compromisso)->where('data_inicio', '=', $data_inicio)->pluck('horario_inicio')->toArray();
        $horarios_termino = Compromisso::all()->where('id', '!=', $id_compromisso)->where('data_inicio', '=', $data_inicio)->pluck('horario_termino')->toArray();

        if(in_array($request->input('horario_inicio'), $horarios_inicio)){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        } else if(in_array($request->input('horario_termino'), $horarios_termino)){
            return response()->json([
                'errors' => [
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ], 200);
        }

        // // Verificar se a data de início é maior que a data de término
        // if(strtotime($data_inicio) > strtotime($data_termino)){
        //     return response()->json([
        //         'errors' => [
        //             'data_inicio' => 'A data de início não pode ser maior que a data de término!',
        //             'data_termino' => 'A data de término não pode ser menor que a data de início!'
        //         ],
        //         'status' => 'error'
        //     ], 200);
        // }

        // Verificar se a hora de início é maior que a hora de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio > $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser maior que o horário de término!',
                    'horario_termino' => 'O horário de término não pode ser menor que o horário de início!'
                ],
                'status' => 'error'
            ], 200);
        } elseif($horario_inicio == $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser igual ao horário de término!',
                    'horario_termino' => 'O horário de término não pode ser igual ao horário de início!'
                ],
                'status' => 'error'
            ], 200);
        }

        $compromisso->titulo = $request->input('titulo');
        $compromisso->data_inicio = date($data_inicio);
        $compromisso->data_termino = date($data_inicio);
        $compromisso->horario_inicio = $horario_inicio;
        $compromisso->horario_termino = $horario_termino;
        $compromisso->cor = $request->input('cor');
        $compromisso->recorrencia = $request->input('recorrencia');
        $compromisso->save();

        return response()->json([
            'message' => 'Compromisso atualizado com sucesso!',
            'status' => 'success',
        ], 200);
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

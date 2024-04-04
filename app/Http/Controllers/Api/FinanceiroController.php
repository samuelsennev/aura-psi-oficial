<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinanceiroEntrada;
use App\Models\FinanceiroSaida;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceiroController extends Controller
{
    public function storeEntrada(Request $request){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string', 'max:25'],
            'valor' => ['required', 'string'],
            'date' => ['required', 'string', 'max:14'],
            'status' => ['required', 'numeric'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $exploded_valor = explode(',', $request->input('valor'));
        $valor_formatted = intval($exploded_valor[0]) + (intval($exploded_valor[1]) * 0.01);

        $exploded_date = explode('/', $request->input('date'));

        $entrada = new FinanceiroEntrada();
        $entrada->user_id = Auth::id();
        $entrada->titulo = $request->input('titulo');
        $entrada->valor = $valor_formatted;
        $entrada->day = $exploded_date[0];
        $entrada->month = $exploded_date[1];
        $entrada->year = $exploded_date[2];
        $entrada->status = $request->input('status');
        $entrada->save();

        return response()->json([
            'message' => 'Entrada adicionada com sucesso!',
            'status' => 'success',
            'nova_entrada' => $entrada
        ], 200);
    }

    public function storeSaida(Request $request){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string', 'max:25'],
            'date' => ['required', 'string', 'max:14'],
            'valor' => ['required', 'string'],
            'status' => ['required', 'numeric'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $exploded_valor = explode(',', $request->input('valor'));
        $valor_formatted = intval($exploded_valor[0]) + (intval($exploded_valor[1]) * 0.01);

        $exploded_date = explode('/', $request->input('date'));

        $saida = new FinanceiroSaida();
        $saida->user_id = Auth::id();
        $saida->titulo = $request->input('titulo');
        $saida->day = $exploded_date[0];
        $saida->month = $exploded_date[1];
        $saida->year = $exploded_date[2];
        $saida->valor = $valor_formatted;
        $saida->status = $request->input('status');
        $saida->save();

        return response()->json([
            'message' => 'Saída adicionada com sucesso!',
            'status' => 'success',
            'nova_saida' => $saida
        ], 200);
    }

    public function updateEntrada(Request $request, $id_entrada){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string', 'max:25'],
            'date' => ['required', 'string', 'max:14'],
            'valor' => ['required', 'string'],
            'status' => ['required', 'numeric'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $entrada = FinanceiroEntrada::all()->where('id', '=', $id_entrada)->where('user_id', '=', Auth::id())->first();

        if(!$entrada){
            return response()->json([
                'message' => 'Essa entrada não existe ou não é sua...',
                'status' => 'error'
            ], 200);
        }

        $exploded_valor = explode(',', $request->input('valor'));
        $valor_formatted = intval($exploded_valor[0]) + (intval($exploded_valor[1]) * 0.01);

        $exploded_date = explode('/', $request->input('date'));

        $entrada->titulo = $request->input('titulo');
        $entrada->day = $exploded_date[0];
        $entrada->month = $exploded_date[1];
        $entrada->year = $exploded_date[2];
        $entrada->valor = $valor_formatted;
        $entrada->status = $request->input('status');
        $entrada->save();

        return response()->json([
            'message' => 'Entrada atualizada com sucesso!',
            'status' => 'success',
            'entrada_atualizada' => $entrada
        ], 200);
    }

    public function updateSaida(Request $request, $id_saida){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string', 'max:25'],
            'valor' => ['required', 'string'],
            'date' => ['required', 'string', 'max:14'],
            'status' => ['required', 'numeric'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $saida = FinanceiroSaida::all()->where('id', '=', $id_saida)->where('user_id', '=', Auth::id())->first();

        if(!$saida){
            return response()->json([
                'message' => 'Essa saída não existe ou não é sua...',
                'status' => 'error'
            ], 200);
        }

        $exploded_valor = explode(',', $request->input('valor'));
        $valor_formatted = intval($exploded_valor[0]) + (intval($exploded_valor[1]) * 0.01);

        $exploded_date = explode('/', $request->input('date'));

        $saida->titulo = $request->input('titulo');
        $saida->day = $exploded_date[0];
        $saida->month = $exploded_date[1];
        $saida->year = $exploded_date[2];
        $saida->valor = $valor_formatted;
        $saida->status = $request->input('status');
        $saida->save();

        return response()->json([
            'message' => 'Saída atualizada com sucesso!',
            'status' => 'success',
            'saida_atualizada' => $saida
        ], 200);
    }

    public function deleteEntrada($id_entrada){
        $entrada = FinanceiroEntrada::all()->where('id', '=', $id_entrada)->where('user_id', '=', Auth::id())->first();

        if(!$entrada){
            return response()->json([
                'message' => 'Essa entrada não existe ou não é sua...',
                'status' => 'error'
            ], 200);
        }

        $entrada->delete();

        return response()->json([
            'message' => 'Entrada deletada com sucesso!',
            'status' => 'success'
        ], 200);
    }

    public function deleteSaida($id_saida){
        $saida = FinanceiroSaida::all()->where('id', '=', $id_saida)->where('user_id', '=', Auth::id())->first();

        if(!$saida){
            return response()->json([
                'message' => 'Essa saída não existe ou não é sua...',
                'status' => 'error'
            ], 200);
        }

        $saida->delete();

        return response()->json([
            'message' => 'Saída deletada com sucesso!',
            'status' => 'success'
        ], 200);
    }

    public function filtrarDados($data_inicial, $data_final){
        $exploded_inicial = explode('-', $data_inicial);
        $exploded_final = explode('-', $data_final);

        $days = [];
        for($i = intval($exploded_inicial[0]); $i <= intval($exploded_final[0]); $i++){
            array_push($days, $i);
        }

        $months = [];
        for($i = intval($exploded_inicial[1]); $i <= intval($exploded_final[1]); $i++){
            array_push($months, $i);
        }

        $years = [];
        for($i = intval($exploded_inicial[2]); $i <= intval($exploded_final[2]); $i++){
            array_push($years, $i);
        }

        // Pegar todas as entradas registradas entre $data_inicial e $data_final
        $entradas = FinanceiroEntrada::all()->where('user_id', '=', Auth::id())
                                            ->whereIn('day', $days)
                                            ->whereIn('month', $months)
                                            ->whereIn('year', $years);

        $saidas = FinanceiroSaida::all()->where('user_id', '=', Auth::id())
                                        ->whereIn('day', $days)
                                        ->whereIn('month', $months)
                                        ->whereIn('year', $years);

        return response()->json([
            'entradas_filtradas' => $entradas,
            'saidas_filtradas' => $saidas
        ], 200);

    }
}

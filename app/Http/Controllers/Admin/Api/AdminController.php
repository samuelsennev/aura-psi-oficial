<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function storeAdmin(Request $request){
        $errors = Validator::make($request->all(), [
            'email' => 'required|email',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'message' => 'Erro ao criar admin!',
                'errors' => $errors,
            ], 200);
        }

        $user = User::where('email', '=', $request->input('email'))->first();

        if(!$user){
            return response()->json([
                'message' => 'Erro ao criar admin!',
                'errors' => [
                    'email' => 'Usuário não encontrado!',
                ]
            ], 200);
        }

        $admins = Admin::where('user_id', '=', $user->id)->first();

        if($admins){
            return response()->json([
                'message' => 'Erro ao criar admin!',
                'errors' => [
                    'email' => 'Este admin já existe!',
                ],
            ], 200);
        }

        $admin = new Admin();
        $admin->user_id = $user->id;
        $admin->role = 1;
        $admin->save();

        return response()->json([
            'message' => 'Admin criado com sucesso!',
            'status' => 'success',
        ], 200);
    }

    public function searchPsi(Request $request){
        $errors = Validator::make($request->all(), [
            'input' => 'required|string',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'message' => 'Erro ao buscar psicólogo!',
                'errors' => $errors,
            ], 200);
        }

        $user = User::where('nome', 'LIKE', '%'.$request->input('input').'%')->first();

        if(!$user){
            return response()->json([
                'message' => 'Erro ao buscar psicólogo!',
                'errors' => [
                    'email' => 'Usuário não encontrado!',
                ]
            ], 200);
        }

        $user->pacientes = $user->pacientes;
        $user->pacientes_automatizados = $user->pacientes_automatizados;

        return response()->json([
            'message' => 'Psicólogo encontrado!',
            'status' => 'success',
            'user' => $user,
        ], 200);
    }
}

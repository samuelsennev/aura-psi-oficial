<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Paciente;
use App\Models\Pagamento;
use App\Models\Sessao;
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

    public function updateStatusSessao(Request $request, $id_sessao){
        $errors = Validator::make($request->all(), [
            'status' => 'required|integer',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'message' => 'Erro ao atualizar status da sessão!',
                'errors' => $errors,
            ], 200);
        }

        $sessao = Sessao::find($id_sessao);

        if(!$sessao){
            return response()->json([
                'message' => 'Erro ao atualizar status da sessão!',
                'errors' => [
                    'sessao' => 'Sessão não encontrada!',
                ],
            ], 200);
        }

        $sessao->status = $request->input('status');
        $sessao->save();

        return response()->json([
            'message' => 'Status da sessão atualizado com sucesso!',
            'status' => 'success',
        ], 200);
    }

    public function updateStatusPagamento(Request $request, $id_pagamento){
        $errors = Validator::make($request->all(), [
            'status' => 'required|integer',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'message' => 'Erro ao atualizar status da sessão!',
                'errors' => $errors,
            ], 200);
        }

        $pagamento = Pagamento::find($id_pagamento);

        if(!$pagamento){
            return response()->json([
                'message' => 'Erro ao atualizar status da sessão!',
                'errors' => [
                    'pagamento' => 'Sessão não encontrada!',
                ],
            ], 200);
        }

        $pagamento->status = $request->input('status');

        if($request->input('status') == '2'){
            $pagamento->data_pagamento = now()->format('Y-m-d');
        }

        $pagamento->save();

        return response()->json([
            'message' => 'Status do pagamento atualizado com sucesso!',
            'status' => 'success',
            'pagamento' => $pagamento,
        ], 200);
    }

    public function deleteUser($user_id){
        $user = User::with(['pacientes'])->find($user_id);

        if(!$user){
            return response()->json([
                'message' => 'Erro ao deletar usuário!',
                'errors' => [
                    'user' => 'Usuário não encontrado!',
                ],
            ], 200);
        }

        // Delete sessões dos pacientes de um usuario
        $user->pacientes->each(function($paciente){
            $paciente->sessoes()->delete();
            $paciente->pagamentos()->delete();
        });

        // Delete pacientes_automatizados de um usuario
        $user->pacientes_automatizados()->delete();

        // Delete pacientes de um usuario
        $user->pacientes()->delete();

        // Deleta o usuário
        $user->delete();

        return response()->json([
            'message' => 'Usuário deletado com sucesso!',
            'status' => 'success',
        ], 200);
    }

    public function suspenderPsi($user_id){
        $user = User::find($user_id);

        if(!$user){
            return response()->json([
                'message' => 'Erro ao suspender psicólogo!',
                'errors' => [
                    'user' => 'Usuário não encontrado!',
                ],
            ], 200);
        }

        // Remover todos os pacientes de $user da automação
        $user->pacientes_automatizados()->delete();

        // Mudar o status de 'automatizado', 'notificar_sessao' e 'notificar_pagamento' de todos os pacientes de $user. Mudar tudo pra 0
        $user->pacientes->each(function($paciente){
            $paciente->automatizado = 0;
            $paciente->notificar_sessao = 0;
            $paciente->notificar_pagamento = 0;
            $paciente->save();
        });

        return response()->json([
            'message' => 'Psicólogo suspenso com sucesso!',
            'status' => 'success',
        ], 200);
    }
}

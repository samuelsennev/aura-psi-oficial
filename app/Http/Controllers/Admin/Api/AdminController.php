<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Paciente;
use App\Models\Pagamento;
use App\Models\Sessao;
use App\Models\TranscriptionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

    public function downloadAudio($transcription_id){
        $transcription = TranscriptionRequest::find($transcription_id);

        if(!$transcription){
            return response()->json([
                'message' => 'Erro ao baixar áudio!',
                'errors' => [
                    'transcription_id' => 'Transcrição não encontrada!',
                ],
            ], 200);
        }

        $exploded_file_path = explode('/public/', $transcription->audio_path)[1];
        $right_file_path = str_replace('/', '\\', $exploded_file_path);
        $file = Storage::get($right_file_path);

        if(!$file){
            return response()->json([
                'message' => 'Erro ao baixar áudio!',
                'errors' => [
                    'audio_path' => 'Áudio não encontrado!',
                ],
            ], 200);
        }

        return response()->download(storage_path('app/public/' . $right_file_path));

        // if(!file_exists($file_path)){
        //     return response()->json([
        //         'message' => 'Erro ao baixar áudio!',
        //         'errors' => [
        //             'audio_path' => 'Áudio não encontrado!',
        //         ],
        //     ], 200);
        // }

        // return Storage::download($transcription->audio_path, $file_name);
    }
}

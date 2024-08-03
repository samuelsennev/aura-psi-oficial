<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Interessado, TranscriptionRequest};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Validator};

class PageController extends Controller
{
    public function storeInteressados(Request $request)
    {
        $errors = Validator::make($request->all(), [
            'nome'  => ['required', 'string'],
            'phone' => ['required', 'string'],
        ])->errors();

        if (count($errors) > 0) {
            return response()->json([
                'errors' => $errors,
            ], 200);
        }

        $interessado = Interessado::create($request->all());

        return response()->json([
            'success' => 'Obrigado por querer fazer parte da Aura!',
        ]);
    }

    public function uploadAudio(Request $request)
    {

        //sleep(10);

        $request->validate([
            'file'              => ['required', 'file'],
            'local_recebimento' => ['required', 'string'],
            'nome_arquivo'      => ['required', 'string'],
        ]);

        // if(count($errors) > 0){
        //     return response()->json([
        //         'errors' => $errors
        //     ], 200);
        // }

        $file = $request->file('file');
        // Substituir " " por "_" e caracteres especiais por "".
        $filtered_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $request->nome_arquivo);

        //formato de nome para o arquivo para evitar que audios com o mesmo nome sejam sobreescritos Ex: 1--sessao-fulano-26-07--1722694276.ogg [id do usuário logado -- nome escolhido pelo usuário -- time do momento do envio ]
        $file_new_name = Auth::id() . '--' . $filtered_name . '--' . time() . '.' . $file->extension();
        $file_path     = '/public/audios/' . $file_new_name;
        $file->move(storage_path('app/public/audios'), $file_new_name);

        $transcription_request                     = new TranscriptionRequest();
        $transcription_request->user_id            = Auth::id();
        $transcription_request->audio_path         = $file_path;
        $transcription_request->transcription_name = $request->nome_arquivo;
        $transcription_request->receive_at         = $request->local_recebimento;
        $transcription_request->save();

        return redirect()->route('web.home');

        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'Áudio enviado com sucesso!'
        // ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Psychologist;

class PsychologistController extends Controller
{
    public function getPsychologists(Request $request){
        dd($request);

        // $response_data = null;

        // switch ($type) {
        //     case 'all-ideas': {
        //         $ideas = Idea::with(
        //             'author', 'join_requests'
        //         )->where(
        //             'showable', 0
        //         )->latest()->paginate(6);

        //         $response_data = $ideas;

        //         break;
        //     }

        //     case 'my-public-ideas': {
        //         $ideas = Idea::with(
        //             'author', 'join_requests'
        //         )->where(
        //             'showable', 0
        //         )->where(
        //             'user_id', Auth::user()->id
        //         )->latest()->paginate(6);

        //         $response_data = $ideas;

        //         break;
        //     }

        //     case 'my-private-ideas': {
        //         $ideas = Idea::with(
        //             'author', 'join_requests'
        //         )->where(
        //             'showable', 1
        //         )->where(
        //             'user_id', Auth::user()->id
        //         )->latest()->paginate(6);

        //         $response_data = $ideas;

        //         break;
        //     }

        //     case 'ideas-im-interested-in': {
        //         $ideas = Idea::with(
        //             'author', 'join_requests'
        //         )->whereHas(
        //             'join_requests', function($query){
        //                 $query->where('user_id', Auth::user()->id);
        //             }
        //         )->latest()->paginate(6);

        //         $response_data = $ideas;

        //         break;
        //     }

        //     return $response_data;
        // }

        // return response()->json($response_data, Response::HTTP_OK);
    }

    public function searchPsy(Request $request){
        $search = $request->input('search');
        $resultados = Psychologist::all()->where('approach', '=', $search);

        if($resultados->count() <= 0){
            return response()->json(['resultados' => null, 'message' => 'Não encontrei nenhum resultado :(']);
        }

        return response()->json(['resultados' => $resultados], 200);
    }
}

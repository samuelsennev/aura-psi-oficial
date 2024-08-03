<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\{Interessado, TranscriptionRequest, User};
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        $quantidade_contas = User::count();

        $contas_com_mais_de_um_acesso = User::join('sessions', 'users.id', '=', 'sessions.user_id')
            ->where('sessions.last_activity', '>=', now()->subMonths(3))
            ->count();

        $contas_acessadas_diariamente = User::join('sessions', 'users.id', '=', 'sessions.user_id')
            ->where('sessions.last_activity', '>=', now()->subDays(1))
            ->count();

        return Inertia::render('Admin/Index', [
            'quantidade_contas'            => $quantidade_contas,
            'contas_com_mais_de_um_acesso' => $contas_com_mais_de_um_acesso,
            'contas_acessadas_diariamente' => $contas_acessadas_diariamente,
        ]);
    }

    public function usuarios()
    {
        $users = User::with(['audio_uploads'])->get();

        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }

    public function transcricoes()
    {
        $transcricoes = TranscriptionRequest::with(['user'])->get();

        return Inertia::render('Admin/Transcricoes', [
            'transcricoes' => $transcricoes,
        ]);
    }

    public function interessados()
    {
        $interessados = Interessado::all();

        return Inertia::render('Admin/Interessados', [
            'interessados' => $interessados,
        ]);
    }
}

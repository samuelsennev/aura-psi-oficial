<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Nota;
use App\Models\Paciente;
use App\Models\Pagamento;
use App\Models\Sessao;
use App\Models\User;
use Illuminate\Http\Request;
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
            'quantidade_contas' => $quantidade_contas,
            'contas_com_mais_de_um_acesso' => $contas_com_mais_de_um_acesso,
            'contas_acessadas_diariamente' => $contas_acessadas_diariamente,
        ]);
    }

    public function sessoes() {
        $sessoes = Sessao::with(['paciente', 'paciente.psicologo'])->orderBy('data_formatada', 'asc')->get();

        return Inertia::render('Admin/Sessoes', [
            'sessoes' => $sessoes,
        ]);
    }

    public function pagamentos() {
        $pagamentos = Pagamento::with(['paciente', 'paciente.psicologo'])->orderBy('data_cobranca', 'asc')->get();

        return Inertia::render('Admin/Pagamentos', [
            'pagamentos' => $pagamentos,
        ]);
    }

    public function psicologos() {
        $psis = User::with(['pacientes'])->get();

        return Inertia::render('Admin/Psicologos', [
            'psicologos' => $psis,
        ]);
    }
}

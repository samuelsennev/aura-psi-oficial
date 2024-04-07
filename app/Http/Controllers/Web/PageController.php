<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Controller;
use App\Models\Compromisso;
use App\Models\FinanceiroEntrada;
use App\Models\FinanceiroSaida;
use App\Models\Paciente;
use App\Models\Psychologist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home(){
        return Inertia::render('Home');
    }

    // public function lojaDeFerramentas(){
    //     return Inertia::render('Ferramentas/Store');
    // }

    // public function minhasFerramentas(){
    //     return Inertia::render('Ferramentas/MinhasFerramentas');
    // }

    public function agenda(){
        $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())
            ->where('data_inicio', '>=', date('Y-m-d', strtotime('last sunday')))
            ->where('data_termino', '<=', date('Y-m-d', strtotime('this saturday')));


        $today = date('D', strtotime('today'));

        if($today == 'Sun'){
            $comeco_semana = date('Y-m-d', strtotime('today'));
            $fim_semana = date('Y-m-d', strtotime('this saturday'));
        } else {
            $comeco_semana = date('Y-m-d', strtotime('last sunday'));
            $fim_semana = date('Y-m-d', strtotime('this saturday'));
        }

        $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())
            ->where('data_inicio', '>=', $comeco_semana)
            ->where('data_termino', '<=', $fim_semana);

        if(count($compromissos) == 0){
            $comeco_semana_passada = date('Y-m-d', strtotime('last sunday'));
            $fim_semana_passada = date('Y-m-d', strtotime($comeco_semana_passada . '+6 days'));

            $compromissos_diarios_semana_passada = Compromisso::all()->where('user_id', '=', Auth::id())
                ->where('data_inicio', '>=', $comeco_semana_passada)
                ->where('data_termino', '<=', $fim_semana_passada)
                ->where('recorrencia', '=', '1');

            if(count($compromissos_diarios_semana_passada) > 0){
                foreach($compromissos_diarios_semana_passada as $compromisso){
                    $novo_compromisso = $compromisso->replicate();
                    $novo_compromisso->data_inicio = date('Y-m-d', strtotime($compromisso->data_inicio . '+1 week'));
                    $novo_compromisso->data_termino = date('Y-m-d', strtotime($compromisso->data_termino . '+1 week'));
                    $novo_compromisso->save();
                }
            }

            $compromissos_semanais_semana_passada = Compromisso::all()->where('user_id', '=', Auth::id())
                ->where('data_inicio', '>=', $comeco_semana_passada)
                ->where('data_termino', '<=', $fim_semana_passada)
                ->where('recorrencia', '=', '2');

            if(count($compromissos_semanais_semana_passada) > 0){
                foreach($compromissos_semanais_semana_passada as $compromisso){
                    $novo_compromisso = $compromisso->replicate();
                    $novo_compromisso->data_inicio = date('Y-m-d', strtotime($compromisso->data_inicio . '+1 week'));
                    $novo_compromisso->data_termino = date('Y-m-d', strtotime($compromisso->data_termino . '+1 week'));
                    $novo_compromisso->save();
                }
            }

            // Se o mês atual for diferente do mês da semana passada, gerar os compromissoss mensais
            if(date('m', strtotime($comeco_semana_passada)) != date('m')){
                $comeco_mes_passado = date('Y-m-d', strtotime('first day of last month'));
                $fim_mes_passado = date('Y-m-d', strtotime('last day of last month'));
                $compromissos_mensais_mes_passado = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('data_inicio', '>=', $comeco_mes_passado)
                    ->where('data_termino', '<=', $fim_mes_passado)
                    ->where('recorrencia', '=', '3');

                if(count($compromissos_mensais_mes_passado) > 0){
                    foreach($compromissos_mensais_mes_passado as $compromisso){
                        $novo_compromisso = $compromisso->replicate();
                        $novo_compromisso->data_inicio = date('Y-m-d', strtotime($compromisso->data_inicio . '+1 month'));
                        $novo_compromisso->data_termino = date('Y-m-d', strtotime($compromisso->data_termino . '+1 month'));
                        $novo_compromisso->save();
                    }
                }
            }

            $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())
                ->where('data_inicio', '>=', $comeco_semana)
                ->where('data_termino', '<=', $fim_semana);


            return Inertia::render('Ferramentas/Agenda/Index', [
                'compromissos' => $compromissos
            ]);
        }

        return Inertia::render('Ferramentas/Agenda/Index', [
            'compromissos' => $compromissos
        ]);
    }

    public function pacientes(){
        $pacientes = Paciente::all()->where('user_id', '=', Auth::id());

        return Inertia::render('Ferramentas/Pacientes/Index', [
            'pacientes' => $pacientes
        ]);
    }

    public function paciente($id){
        $paciente = Paciente::with(['anotacoes', 'sessoes'])->where('id', '=', $id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        return Inertia::render('Ferramentas/Pacientes/Paciente', [
            'paciente' => $paciente,
        ]);
    }

    public function sessao($id_paciente, $id_sessao){
        $paciente = Paciente::where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return redirect()->route('web.pacientes');
        }

        $sessao = $paciente->sessoes->where('id', '=', $id_sessao)->first();

        if(!$sessao){
            return redirect()->route('web.paciente', ['id_paciente' => $id_paciente]);
        }

        $sessao->anotacoes;

        return Inertia::render('Ferramentas/Pacientes/Sessao', [
            'id_paciente' => $id_paciente,
            'sessao' => $sessao,
        ]);
    }

    public function financeiro(){
        $now = time();
        $current_day = date('d', $now);
        $current_month = date('m', $now);
        $current_year = '20' . date('y', $now);

        $days = [];

        for($i = 1; $i <= intval($current_day); $i++){
            array_push($days, $i);
        }

        $total_entrada = 0;
        $entradas = FinanceiroEntrada::all()->where('user_id', '=', Auth::id())
                                            ->whereIn('day', $days)
                                            ->where('month', '=', $current_month)
                                            ->where('year', '=', $current_year);

        foreach($entradas as $entrada){
            $total_entrada += $entrada->valor;
        }

        $total_saida = 0;
        $saidas = FinanceiroSaida::all()->where('user_id', '=', Auth::id())
                                        ->whereIn('day', $days)
                                        ->where('month', '=', $current_month)
                                        ->where('year', '=', $current_year);

        foreach($saidas as $saida){
            $total_saida += $saida->valor;
        }

        $data_inicial =  '01/' . $current_month . '/' . $current_year;
        $data_final = $current_day . '/' . $current_month . '/' . $current_year;

        $intervalo_definido = [$data_inicial, $data_final];

        return Inertia::render('Ferramentas/Financeiro/Index', [
            'entradas' => $entradas,
            'saidas' => $saidas,
            'total_entrada' => $total_entrada,
            'total_saida' => $total_saida,
            'intervalo_datas' => $intervalo_definido, // Intervalo inicial de visualização para o financeiro
            'intervalo_dias' => $days,
        ]);
    }

    public function psychologists(){
        $psychologists = Psychologist::all();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'psychologists' => $psychologists,
        ]);
    }
}

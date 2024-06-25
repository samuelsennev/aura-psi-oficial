<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\Pagamento;
use App\Models\Sessao;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    public function consultarDatasNoMes($dia_da_semana){
        // Obter o ano e o mês atuais
        $ano_atual = date("Y");
        $mes_atual = date("m");

        // Obter o número de dias no mês atual
        $numero_de_dias = cal_days_in_month(CAL_GREGORIAN, $mes_atual, $ano_atual);

        // Array para armazenar as datas do dia da semana
        $datas = [];

        // Iterar sobre cada dia do mês
        for ($dia = 1; $dia <= $numero_de_dias; $dia++) {
            // Obter o índice do dia da semana para a data atual (1 = Segunda-feira, ..., 7 = Domingo)
            $indice_dia = date("N", strtotime("$ano_atual-$mes_atual-$dia"));

            // Verificar se o índice do dia da semana corresponde ao fornecido
            if ($indice_dia == $dia_da_semana) {
                $datas[] = "$ano_atual-$mes_atual-$dia";
            }
        }

        return $datas;
    }

    // Pacientes
    public function storePaciente(Request $request){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'email' => ['email'],
            'whatsapp' => ['string', 'max_digits:13'],
            'recorrencia_consulta' => ['required', 'string'],
            'dia_da_semana' => ['required', 'string'],
            'horario_inicio' => ['required', 'string', 'max:5'],
            'horario_termino' => ['required', 'string', 'max:5'],
            'valor_sessao' => ['required', 'string'],
            'recorrencia_pagamento' => ['required', 'string'],
            'ocasiao_pagamento' => ['required', 'string'],
            'chave_pix' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se o horário de início é menor que o horário de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio >= $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início deve ser menor que o horário de término...'
                ]
            ], 200);
        }

        // Criar paciente
        $paciente = new Paciente();
        $paciente->user_id = Auth::id();
        $paciente->nome = $request->input('nome');
        $paciente->email = $request->input('email');
        $paciente->whatsapp = $request->input('whatsapp');
        $paciente->save();

        // Criar sessões
        $sessoes = $this->consultarDatasNoMes($request->input('dia_da_semana'));
        foreach($sessoes as $data_sessao){
            $sessao = new Sessao();
            $sessao->paciente_id = $paciente->id;
            $sessao->titulo = $paciente->nome;
            $sessao->recorrencia = $request->input('recorrencia_consulta');
            $sessao->dia_da_semana = $request->input('dia_da_semana');
            $sessao->horario_inicio = $request->input('horario_inicio');
            $sessao->horario_termino = $request->input('horario_termino');
            $sessao->data_formatada = $data_sessao;
            $sessao->status = 0; // 0 = Não notificada, 1 = Notificada, 2 = Realizada, 3 = Reagendamento, 4 = Cancelada
            $sessao->save();
        }

        // Criar pagamentos pendentes
        $recorrencia_pagamento = $request->input('recorrencia_pagamento');

        switch ($recorrencia_pagamento) {
            case '1': // Por sessão
                foreach($sessoes as $data_sessao){
                    $pagamento = new Pagamento();
                    $pagamento->paciente_id = $paciente->id;
                    $pagamento->valor = $request->input('valor_sessao');
                    $pagamento->recorrencia = $request->input('recorrencia_pagamento');
                    $pagamento->ocasiao = $request->input('ocasiao_pagamento');
                    $pagamento->chave_pix = $request->input('chave_pix');
                    $pagamento->data_cobranca = $data_sessao;
                    $pagamento->save();
                }
                break;
            case '2': // Mensal
                $pagamento = new Pagamento();
                $pagamento->paciente_id = $paciente->id;
                $pagamento->valor = strval(intval($request->input('valor_sessao')) * count($sessoes));
                $pagamento->recorrencia = $request->input('recorrencia_pagamento');
                $pagamento->ocasiao = $request->input('ocasiao_pagamento');
                $pagamento->chave_pix = $request->input('chave_pix');

                $data_cobranca = null;
                switch ($request->input('ocasiao_pagamento')) {
                    case '1':
                        $data_cobranca = date('Y-m-5');
                        break;
                    case '2':
                        $data_cobranca = date('Y-m-30');
                        break;
                    case '3':
                        $data_cobranca = date('Y-m-5', strtotime("+1 month"));
                        break;
                    default:
                        $data_cobranca = date('Y-m-5');
                        break;
                }

                $pagamento->data_cobranca = $data_cobranca;
                $pagamento->save();
                break;
        }

        return response()->json([
            'message' => 'Paciente adicionado com sucesso!',
            'status' => 'success',
            'novo_paciente' => $paciente
        ], 200);
    }

    public function updatePaciente(Request $request, $id_paciente){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'email' => ['email'],
            'whatsapp' => ['string', 'max_digits:13'],
            'recorrencia_consulta' => ['required', 'string'],
            'dia_da_semana' => ['required', 'string'],
            'horario_inicio' => ['required', 'string', 'max:5'],
            'horario_termino' => ['required', 'string', 'max:5'],
            'valor_sessao' => ['required', 'string'],
            'recorrencia_pagamento' => ['required', 'string'],
            'ocasiao_pagamento' => ['required', 'string'],
            'chave_pix' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se o horário de início é menor que o horário de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio >= $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início deve ser menor que o horário de término...'
                ]
            ], 200);
        }

        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        // Atualizar paciente
        // Atualizar sessões
        // Atualizar pagamentos pendentes

        // $paciente->nome = $request->input('nome');
        // $paciente->recorrencia_consulta = $request->input('recorrencia_consulta');
        // $paciente->dia_da_semana = $request->input('dia_da_semana');
        // $paciente->horario_inicio = $request->input('horario_inicio');
        // $paciente->horario_termino = $request->input('horario_termino');
        // $paciente->valor_sessao = $request->input('valor_sessao');
        // $paciente->save();

        // return response()->json([
        //     'message' => 'Paciente atualizado com sucesso!',
        //     'status' => 'success',
        //     'paciente_atualizado' => $paciente
        // ], 200);
    }

    public function deletePaciente($id_paciente){
        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        // Delete everything related to this paciente
        // 1 - Excluir todas as anotações das sessões e as sessões
        $sessoes = $paciente->sessoes()->get();
        foreach($sessoes as $sessao){
            $sessao->anotacoes()->delete();
            $sessao->delete();
        }

        // 2 - Excluir todas as anotações gerais
        $anotacoes = $paciente->anotacoes()->get();
        foreach($anotacoes as $anotacao){
            $anotacao->delete();
        }

        // 3 - Excluir o paciente
        $paciente->delete();

        return response()->json([
            'message' => 'Paciente excluído(a) com sucesso!',
            'status' => 'success'
        ], 200);
    }
}

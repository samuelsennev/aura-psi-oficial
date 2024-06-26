<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Automacao;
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

    public function criarSessoes($paciente, $dados_sessao, $datas_sessao){
        foreach($datas_sessao as $data){
            $sessao = new Sessao();
            $sessao->paciente_id = $paciente->id;
            $sessao->titulo = $paciente->nome;
            $sessao->recorrencia = $dados_sessao['recorrencia'];
            $sessao->dia_da_semana = $dados_sessao['dia_da_semana'];
            $sessao->horario_inicio = $dados_sessao['horario_inicio'];
            $sessao->horario_termino = $dados_sessao['horario_termino'];
            $sessao->data_formatada = $data;
            $sessao->status = $dados_sessao['status']; // 0 = Não notificada, 1 = Notificada, 2 = Realizada, 3 = Reagendamento, 4 = Cancelada
            $sessao->save();
        }
    }

    public function criarPagamentos($paciente, $dados_pagamento, $datas_sessoes){
        switch ($dados_pagamento['recorrencia']) {
            case '1': // Por sessão
                foreach($datas_sessoes as $data_sessao){
                    $pagamento = new Pagamento();
                    $pagamento->paciente_id = $paciente->id;
                    $pagamento->valor = $dados_pagamento['valor'];
                    $pagamento->recorrencia = $dados_pagamento['recorrencia'];
                    $pagamento->ocasiao = $dados_pagamento['ocasiao'];
                    $pagamento->chave_pix = $dados_pagamento['chave_pix'];
                    $pagamento->data_cobranca = $data_sessao;
                    $pagamento->save();
                }
                break;
            case '2': // Mensal
                $pagamento = new Pagamento();
                $pagamento->paciente_id = $paciente->id;
                $pagamento->valor = strval(intval($dados_pagamento['valor']) * count($datas_sessoes));
                $pagamento->recorrencia = $dados_pagamento['recorrencia'];
                $pagamento->ocasiao = $dados_pagamento['ocasiao'];
                $pagamento->chave_pix = $dados_pagamento['chave_pix'];

                $data_cobranca = null;
                switch ($dados_pagamento['ocasiao']) {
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
    }

    public function automatizarPaciente($paciente, $action){
        $paciente_automatizado = $paciente->automatizado()->first();

        if($paciente_automatizado){
            switch ($action) {
                case '1':
                    return response()->json([
                        'message' => 'Esse paciente já está automatizado...',
                        'status' => 'error'
                    ], 200);
                    break;
                case '2':
                    $paciente_automatizado->delete();
                    return response()->json([
                        'message' => 'Paciente desautomatizado com sucesso!',
                        'status' => 'success'
                    ], 200);
                    break;
            }
        }

        if($action == '2'){
            return response()->json([
                'message' => 'Esse paciente não está automatizado...',
                'status' => 'error'
            ], 200);
        }

        $automacao = new Automacao();
        $automacao->paciente_id = $paciente->id;
        $automacao->save();

        return response()->json([
            'message' => 'Paciente automatizado com sucesso!',
            'status' => 'success',
            'paciente_automatizado' => $paciente_automatizado
        ], 200);
    }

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
            'automatizar' => ['required', 'string'],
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
        $datas_sessoes = $this->consultarDatasNoMes($request->input('dia_da_semana'));
        $dados_sessao = [
            'recorrencia' => $request->input('recorrencia_consulta'),
            'dia_da_semana' => $request->input('dia_da_semana'),
            'horario_inicio' => $request->input('horario_inicio'),
            'horario_termino' => $request->input('horario_termino'),
            'status' => 0
        ];
        $this->criarSessoes($paciente, $dados_sessao, $datas_sessoes);

        // Criar pagamentos pendentes
        $dados_pagamento = [
            'valor' => $request->input('valor_sessao'),
            'recorrencia' => $request->input('recorrencia_pagamento'),
            'ocasiao' => $request->input('ocasiao_pagamento'),
            'chave_pix' => $request->input('chave_pix')
        ];
        $this->criarPagamentos($paciente, $dados_pagamento, $datas_sessoes);

        // Automatizar paciente
        $this->automatizarPaciente($paciente, $request->input('automatizar'));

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
        $paciente->nome = $request->input('nome');
        $paciente->email = $request->input('email');
        $paciente->whatsapp = $request->input('whatsapp');
        $paciente->save();

        // Atualizar sessões
        // Apagar sessões antigas
        $sessoes = $paciente->sessoes()->get();
        foreach($sessoes as $sessao){
            $sessao->delete();
        }

        // Criar novas sessões
        $datas_sessoes = $this->consultarDatasNoMes($request->input('dia_da_semana'));
        $dados_sessao = [
            'recorrencia' => $request->input('recorrencia_consulta'),
            'dia_da_semana' => $request->input('dia_da_semana'),
            'horario_inicio' => $request->input('horario_inicio'),
            'horario_termino' => $request->input('horario_termino'),
            'status' => 0
        ];
        $this->criarSessoes($paciente, $dados_sessao, $datas_sessoes);

        // Atualizar pagamentos pendentes
        // Apagar pagamentos antigos
        $pagamentos = $paciente->pagamentos()->get();
        foreach($pagamentos as $pagamento){
            $pagamento->delete();
        }

        // Criar pagamentos pendentes
        $dados_pagamento = [
            'valor' => $request->input('valor_sessao'),
            'recorrencia' => $request->input('recorrencia_pagamento'),
            'ocasiao' => $request->input('ocasiao_pagamento'),
            'chave_pix' => $request->input('chave_pix')
        ];
        $this->criarPagamentos($paciente, $dados_pagamento, $datas_sessoes);

        // Automatizar paciente
        $this->automatizarPaciente($paciente, $request->input('automatizar'));

        $paciente->sessoes = $paciente->sessoes()->get();
        $paciente->pagamentos = $paciente->pagamentos()->get();

        return response()->json([
            'message' => 'Paciente atualizado com sucesso!',
            'status' => 'success',
            'paciente_atualizado' => $paciente
        ], 200);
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

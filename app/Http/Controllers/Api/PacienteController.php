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
                if($dia < 10){
                    $dia = '0'.$dia;
                }

                $datas[] = "$ano_atual-$mes_atual-$dia";
            }
        }

        return $datas;
    }

    public function criarSessoes($paciente, $dados_sessao, $datas_sessao){
        $sessoes = [];
        foreach($datas_sessao as $data){
            $sessao = new Sessao();
            $sessao->paciente_id = $paciente->id;
            $sessao->titulo = $paciente->nome;
            $sessao->recorrencia = $dados_sessao['recorrencia'];
            $sessao->dia_da_semana = $dados_sessao['dia_da_semana'];
            $sessao->horario_inicio = $dados_sessao['horario_inicio'];
            $sessao->horario_termino = $dados_sessao['horario_termino'];
            $sessao->data_formatada = $data;
            $sessao->status = $dados_sessao['status'];
            $sessao->save();

            array_push($sessoes, $sessao);
        }

        return $sessoes;
    }

    public function criarPagamentos($paciente, $dados_pagamento, $sessoes){
        foreach($sessoes as $sessao){
            $pagamento = new Pagamento();
            $pagamento->paciente_id = $paciente->id;
            $pagamento->sessao_id = $sessao->id;
            $pagamento->valor = $dados_pagamento['valor'];
            $pagamento->recorrencia = $dados_pagamento['recorrencia'];
            $pagamento->ocasiao = $dados_pagamento['ocasiao'];

            if($dados_pagamento['recorrencia'] == '2'){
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
            } else {
                $pagamento->data_cobranca = $sessao->data_formatada;
            }

            $pagamento->chave_pix = $dados_pagamento['chave_pix'];
            $pagamento->save();
        }
    }

    public function storePaciente(Request $request){
       
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'email' => ['nullable', 'email'],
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

        // Verifica se já tem algum outro paciente na mesma data e horario
        $datas_sessoes = $this->consultarDatasNoMes($request->input('dia_da_semana'));
        $sessoes = Sessao::all()
                            ->where('dia_da_semana', '=', $request->input('dia_da_semana'))
                            ->where('horario_inicio', '=', $request->input('horario_inicio'))
                            ->where('horario_termino', '=', $request->input('horario_termino'))
                            ->whereIn('data_formatada', $datas_sessoes)
                            ->where('user_id', '=', Auth::id())
                            ->first();

        if($sessoes){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'Já existe um paciente nesse horário e nesse dia...'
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
        $sessoes = $this->criarSessoes($paciente, $dados_sessao, $datas_sessoes);

        // Criar presenças nas sessoes - default = '0' (ausente)
        foreach($sessoes as $sessao){
            $sessao->presencas()->create([
                'paciente_id' => $paciente->id,
                'sessao_id' => $sessao->id,
                'status' => 0
            ]);
        }

        // Criar pagamentos pendentes
        $dados_pagamento = [
            'valor' => $request->input('valor_sessao'),
            'recorrencia' => $request->input('recorrencia_pagamento'),
            'ocasiao' => $request->input('ocasiao_pagamento'),
            'chave_pix' => $request->input('chave_pix')
        ];
        $this->criarPagamentos($paciente, $dados_pagamento, $sessoes);

        // Automatizar paciente
        if($request->input('automatizar') == '1'){
            $automacao = Automacao::all()->where('paciente_id', '=', $paciente->id)->first();

            if(!$automacao){
                $automacao = new Automacao();
                $automacao->paciente_id = $paciente->id;
                $automacao->save();
            }
        } else {
            $automacao = Automacao::all()->where('paciente_id', '=', $paciente->id)->first();
            if($automacao){
                $automacao->delete();
            }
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
            'email' => ['nullable', 'email'],
            'whatsapp' => ['string', 'max_digits:13'],
            'recorrencia_consulta' => ['required', 'string'],
            'dia_da_semana' => ['required', 'string'],
            'horario_inicio' => ['required', 'string', 'max:5'],
            'horario_termino' => ['required', 'string', 'max:5'],
            'valor_sessao' => ['required', 'string'],
            'recorrencia_pagamento' => ['required', 'string'],
            'ocasiao_pagamento' => ['required', 'string'],
            'chave_pix' => ['required', 'string'],
            'notificar_sessao' => ['required'],
            'notificar_pagamento' => ['required']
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

        // Verifica se já tem algum outro paciente na mesma data e horario
        $datas_sessoes = $this->consultarDatasNoMes($request->input('dia_da_semana'));
        $sessoes = Sessao::all()
                            ->where('dia_da_semana', '=', $request->input('dia_da_semana'))
                            ->where('horario_inicio', '=', $request->input('horario_inicio'))
                            ->where('horario_termino', '=', $request->input('horario_termino'))
                            ->whereIn('data_formatada', $datas_sessoes)
                            ->where('paciente_id', '!=', $id_paciente)
                            ->where('user_id', '=', Auth::id())
                            ->first();

        if($sessoes){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'Já existe um paciente nesse horário e nesse dia...'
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
        $paciente->notificar_sessao = $request->input('notificar_sessao');
        $paciente->notificar_pagamento = $request->input('notificar_pagamento');
        $paciente->save();

        // Atualizar sessões
        // Apagar as sessões antigas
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
        $sessoes = $this->criarSessoes($paciente, $dados_sessao, $datas_sessoes);

        // Criar presenças nas sessoes - default = '0' (ausente)
        foreach($sessoes as $sessao){
            $sessao->presencas()->create([
                'paciente_id' => $paciente->id,
                'sessao_id' => $sessao->id,
                'status' => 0
            ]);
        }

        // Atualizar pagamentos pendentes
        // Apagar os pagamentos antigos
        $pagamentos = $paciente->pagamentos()->get();
        foreach($pagamentos as $pagamento){
            $pagamento->delete();
        }

        // Criar novos pagamentos
        $dados_pagamento = [
            'valor' => $request->input('valor_sessao'),
            'recorrencia' => $request->input('recorrencia_pagamento'),
            'ocasiao' => $request->input('ocasiao_pagamento'),
            'chave_pix' => $request->input('chave_pix')
        ];
        $this->criarPagamentos($paciente, $dados_pagamento, $sessoes);

        // Automatizar paciente
        if($request->input('automatizar') == '1'){
            $automacao = Automacao::all()->where('paciente_id', '=', $paciente->id)->first();

            if(!$automacao){
                $automacao = new Automacao();
                $automacao->paciente_id = $paciente->id;
                $automacao->save();
            }
        } else {
            $automacao = Automacao::all()->where('paciente_id', '=', $paciente->id)->first();
            if($automacao){
                $automacao->delete();
            }
        }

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

    public function storeFrequencia($id_paciente, $sessao_id){
        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        $sessao = $paciente->sessoes()->where('id', '=', $sessao_id)->first();

        if(!$sessao){
            return response()->json([
                'message' => 'Essa sessão não existe ou não é desse paciente...',
                'status' => 'error'
            ], 200);
        }

        $presenca = $sessao->presencas()->where('paciente_id', '=', $paciente->id)->first();

        $message = '';
        switch ($presenca->presente) {
            case '1':
                $presenca->presente = '0';
                $presenca->save();
                $message = 'Frequência removida com sucesso!';
                break;
            case '0':
                $presenca->presente = '1';
                $presenca->save();
                $message = 'Frequência registrada com sucesso!';
                break;
        }

        return response()->json([
            'message' => $message,
            'status' => 'success'
        ], 200);
    }

    public function adicionarPacienteNaAutomacao($id_paciente){
        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        $paciente_automatizado = Automacao::all()->where('paciente_id', '=', $paciente->id)->first();

        if($paciente_automatizado){
            $paciente_automatizado->delete();

            return response()->json([
                'message' => 'Paciente removido da automação com sucesso!',
                'action' => 'remove',
                'status' => 'success'
            ], 200);
        }

        $automacao = new Automacao();
        $automacao->paciente_id = $paciente->id;
        $automacao->save();

        return response()->json([
            'message' => 'Paciente adicionado na automação com sucesso!',
            'action' => 'add',
            'status' => 'success'
        ], 200);
    }

    public function updateSessao(Request $request, $paciente_id, $sessao_id){
        $errors = Validator::make($request->all(), [
            'data_sessao' => ['required', 'string'],
            'horario_inicio' => ['required', 'string', 'max:5'],
            'horario_termino' => ['required', 'string', 'max:5'],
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

        $data_sessao = date('Y-m-d', strtotime($request->input('data_sessao')));
        $sessoes = Sessao::all()
                            ->where('horario_inicio', '=', $request->input('horario_inicio'))
                            ->where('horario_termino', '=', $request->input('horario_termino'))
                            ->where('data_formatada', '=', $data_sessao)
                            ->where('paciente_id', '!=', $paciente_id)
                            ->where('user_id', '=', Auth::id())
                            ->first();

        if($sessoes){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'Já existe um paciente nesse horário e nesse dia...'
                ]
            ], 200);
        }

        $paciente = Paciente::all()->where('id', '=', $paciente_id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        $sessao = $paciente->sessoes()->where('id', '=', $sessao_id)->first();

        if(!$sessao){
            return response()->json([
                'message' => 'Essa sessão não existe ou não é desse paciente...',
                'status' => 'error'
            ], 200);
        }

        $sessao->dia_da_semana = date('N', strtotime($request->input('data_sessao')));
        $sessao->data_formatada = $data_sessao;
        $sessao->horario_inicio = $request->input('horario_inicio');
        $sessao->horario_termino = $request->input('horario_termino');
        $sessao->status = 0;
        $sessao->save();

        // Atualizar presenças
        $presenca = $sessao->presencas()->where('paciente_id', '=', $paciente->id)->first();

        if($presenca){
            $presenca->presente = 0;
            $presenca->save();
        }

        return response()->json([
            'message' => 'Sessão atualizada com sucesso!',
            'status' => 'success',
            'sessao_atualizada' => $sessao
        ], 200);
    }
}

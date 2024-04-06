<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnotacaoSessao;
use App\Models\HistoricoPaciente;
use App\Models\Nota;
use App\Models\Paciente;
use App\Models\Sessao;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    // Pacientes
    public function storePaciente(Request $request){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'data_nascimento' => ['required', 'string', 'max:10'],
            // 'cpf' => ['required', 'string', 'max:14'],
            'estado_civil' => ['required', 'string'],
            'cidade' => ['required', 'string'],
            'estado' => ['required', 'string'],
            'celular' => ['required', 'string'],
            'profissao' => ['required', 'string'],
            'nivel_escolaridade' => ['required', 'string'],
        ])->errors();

        if(!count($errors) > 0){
            $paciente = new Paciente();
            $paciente->user_id = Auth::id();
            $paciente->nome = $request->input('nome');
            $paciente->data_nascimento = $request->input('data_nascimento');

            $fake_cpf = "000.000.000-00";
            $paciente->cpf = $fake_cpf;
            // $paciente->cpf = $request->input('cpf');

            $paciente->estado_civil = $request->input('estado_civil');
            $paciente->cidade = $request->input('cidade');
            $paciente->estado = $request->input('estado');
            $paciente->celular = $request->input('celular');
            $paciente->profissao = $request->input('profissao');
            $paciente->nivel_escolaridade = $request->input('nivel_escolaridade');
            $paciente->save();

            // Salvar em histórico_pacientes
            $historico = new HistoricoPaciente();
            $historico->user_id = Auth::id();
            $historico->acao = 1;
            $historico->save();

            return response()->json([
                'message' => 'Paciente adicionado com sucesso!',
                'status' => 'success',
                'novo_paciente' => $paciente
            ], 200);
        } else {
            return response()->json([
                'errors' => $errors
            ], 200);
        }
    }

    public function updatePaciente(Request $request, $id_paciente){
        $errors = Validator::make($request->all(), [
            'nome' => ['required', 'string'],
            'data_nascimento' => ['required', 'string', 'max:10'],
            // 'cpf' => ['required', 'string', 'max:14'],
            'estado_civil' => ['required', 'string'],
            'cidade' => ['required', 'string'],
            'estado' => ['required', 'string'],
            'celular' => ['required', 'string'],
            'profissao' => ['required', 'string'],
            'nivel_escolaridade' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        $paciente->user_id = Auth::id();
        $paciente->nome = $request->input('nome');
        $paciente->data_nascimento = $request->input('data_nascimento');

        $fake_cpf = "000.000.000-00";
        $paciente->cpf = $fake_cpf;
        // $paciente->cpf = $request->input('cpf');

        $paciente->estado_civil = $request->input('estado_civil');
        $paciente->cidade = $request->input('cidade');
        $paciente->estado = $request->input('estado');
        $paciente->celular = $request->input('celular');
        $paciente->profissao = $request->input('profissao');
        $paciente->nivel_escolaridade = $request->input('nivel_escolaridade');
        $paciente->save();

        return response()->json([
            'message' => 'Paciente atualizado com sucesso!',
            'status' => 'success',
            'paciente_atualizado' => $paciente
        ], 200);
    }

    public function deletePaciente(Request $request, $id_paciente){
        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error'
            ], 200);
        }

        // Adicionar esta ação no histórico
        $historico = new HistoricoPaciente();
        $historico->user_id = Auth::id();
        $historico->acao = 2;
        $historico->motivo = $request->input('motivo_exclusao');
        $historico->save();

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

    // Anotações Gerais do Paciente
    public function storeAnotacao(Request $request, $id){
        $errors = Validator::make($request->all(), [
            'conteudo_anotacao' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se o paciente em questão existe E é um paciente de Auth::id()
        $paciente = Paciente::all()->where('id', '=', $id)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error',
            ]);
        }

        $anotacao = new Nota();
        $anotacao->paciente_id = $id;
        $anotacao->conteudo_anotacao = $request->input('conteudo_anotacao');
        $anotacao->save();

        return response()->json([
            'message' => 'Anotação adicionada com sucesso!',
            'status' => 'success',
            'anotacao_adicionada' => $anotacao
        ], 200);
    }

    public function updateAnotacao(Request $request, $id_anotacao){
        $errors = Validator::make($request->all(), [
            'conteudo_anotacao' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se a anotação em questão existe e é de um paciente de Auth::id()
        $anotacao = Nota::with('paciente')->where('id', '=', $id_anotacao)->first();
        $psicologo_responsavel = $anotacao->paciente->user_id;

        if(!$anotacao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa anotação não existe ou não é sua...',
                'status' => 'error',
            ]);
        }

        $anotacao->conteudo_anotacao = $request->input('conteudo_anotacao');
        $anotacao->save();

        return response()->json([
            'message' => 'Anotação atualizada com sucesso!',
            'status' => 'success',
            'anotacao_atualizada' => $anotacao
        ], 200);
    }

    public function destroyAnotacao($id_anotacao){
        // Verifica se a anotação em questão existe e é de um paciente de Auth::id()
        $anotacao = Nota::with('paciente')->where('id', '=', $id_anotacao)->first();
        $psicologo_responsavel = $anotacao->paciente->user_id;

        if(!$anotacao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa anotação não existe ou não é sua...',
                'status' => 'error',
            ]);
        }

        $anotacao_excluida = $anotacao;
        $anotacao->delete();

        return response()->json([
            'message' => 'Anotação excluída com sucesso!',
            'status' => 'success',
            'anotacao_excluida' => $anotacao_excluida,
        ], 200);
    }

    // Sessões
    public function storeSessao(Request $request, $id_paciente){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se o paciente em questão existe E é um paciente de Auth::id()
        $paciente = Paciente::all()->where('id', '=', $id_paciente)->where('user_id', '=', Auth::id())->first();

        if(!$paciente){
            return response()->json([
                'message' => 'Esse paciente não existe ou não é seu...',
                'status' => 'error',
            ]);
        }

        $sessao = new Sessao();
        $sessao->paciente_id = $id_paciente;
        $sessao->titulo = $request->input('titulo');
        $sessao->save();

        return response()->json([
            'message' => 'Sessão adicionada com sucesso!',
            'status' => 'success',
            'sessao_adicionada' => $sessao
        ], 200);
    }

    public function updateSessao(Request $request, $id_sessao){
        $errors = Validator::make($request->all(), [
            'titulo' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se a sessão em questão existe e é de um paciente de Auth::id()
        $sessao = Sessao::with('paciente')->where('id', '=', $id_sessao)->first();
        $psicologo_responsavel = $sessao->paciente->user_id;

        if(!$sessao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa sessão não existe ou não é sua...',
                'status' => 'error',
            ]);
        }

        $sessao->titulo = $request->input('titulo');
        $sessao->save();

        return response()->json([
            'message' => 'Sessão atualizada com sucesso!',
            'status' => 'success',
            'sessao_atualizada' => $sessao
        ], 200);
    }

    public function deleteSessao($id_sessao){
        // Verifica se a sessão em questão existe e é de um paciente de Auth::id()
        $sessao = Sessao::with('paciente')->where('id', '=', $id_sessao)->first();
        $psicologo_responsavel = $sessao->paciente->user_id;

        if(!$sessao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa sessão não existe ou não é de um paciente seu...',
                'status' => 'error',
            ]);
        }

        $sessao_excluida = $sessao;
        $sessao->delete();

        return response()->json([
            'message' => 'Sessão excluída com sucesso!',
            'status' => 'success',
            'sessao_excluida' => $sessao_excluida,
        ], 200);
    }

    // Anotações das Sessões
    public function storeAnotacaoSessao(Request $request, $id_sessao){
        $errors = Validator::make($request->all(), [
            'conteudo_anotacao' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se a sessão em questão existe e é de um paciente de Auth::id()
        $sessao = Sessao::with('paciente')->where('id', '=', $id_sessao)->first();
        $psicologo_responsavel = $sessao->paciente->user_id;

        if(!$sessao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa sessão não existe ou não é de um paciente seu...',
                'status' => 'error',
            ]);
        }

        $anotacao = new AnotacaoSessao();
        $anotacao->sessao_id = $id_sessao;
        $anotacao->paciente_id = $sessao->paciente->id;
        $anotacao->conteudo = $request->input('conteudo_anotacao');
        $anotacao->save();

        return response()->json([
            'message' => 'Anotação adicionada com sucesso!',
            'status' => 'success',
            'anotacao_adicionada' => $anotacao
        ], 200);
    }

    public function updateAnotacaoSessao(Request $request, $id_anotacao){
        $errors = Validator::make($request->all(), [
            'conteudo_anotacao' => ['required', 'string'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Verifica se a anotação em questão existe e é de um paciente de Auth::id()
        $anotacao = AnotacaoSessao::with('sessao.paciente')->where('id', '=', $id_anotacao)->first();
        $psicologo_responsavel = $anotacao->sessao->paciente->user_id;

        if(!$anotacao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa anotação não existe ou não é sua...',
                'status' => 'error',
            ]);
        }

        $anotacao->conteudo = $request->input('conteudo_anotacao');
        $anotacao->save();

        return response()->json([
            'message' => 'Anotação atualizada com sucesso!',
            'status' => 'success',
            'anotacao_atualizada' => $anotacao
        ], 200);
    }

    public function deleteAnotacaoSessao($id_anotacao){
        // Verifica se a anotação em questão existe e é de um paciente de Auth::id()
        $anotacao = AnotacaoSessao::with('sessao.paciente')->where('id', '=', $id_anotacao)->first();
        $psicologo_responsavel = $anotacao->sessao->paciente->user_id;

        if(!$anotacao || $psicologo_responsavel != Auth::id()){
            return response()->json([
                'message' => 'Essa anotação não existe ou não é sua...',
                'status' => 'error',
            ]);
        }

        $anotacao_excluida = $anotacao;
        $anotacao->delete();

        return response()->json([
            'message' => 'Anotação excluída com sucesso!',
            'status' => 'success',
            'anotacao_excluida' => $anotacao_excluida,
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compromisso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;

class AgendaController extends Controller
{
    public function getCompromissosDiarios($dia){
        $dia = $dia < 10 ? '0' . $dia : $dia;
        $date = date('Y') . '-' . date('m') . '-' . $dia;
        $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $date);

        if(count($compromissos) == 0){
            return response()->json([
                'message' => 'Nenhum compromisso encontrado para o dia informado!',
                'status' => 'error'
            ], 200);
        }

        return response()->json([
            'compromissos' => $compromissos,
            'status' => 'success'
        ], 200);
    }

    public function getCompromisso($codigo_compromisso)
    {
        $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())->where('codigo', '=', $codigo_compromisso);

        if(count($compromissos) == 0){
            return response()->json([
                'message' => 'Compromisso não encontrado!',
                'status' => 'error'
            ], 404);
        }

        $compromissos = $compromissos->values();

        return response()->json([
            'compromissos' => $compromissos,
            'status' => 'success'
        ], 200);
    }

    public function storeCompromisso(Request $request)
    {
        $errors = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'data_inicio' => 'required|string',
            // 'data_termino' => 'required|string',
            'horario_inicio' => 'required|numeric',
            'horario_termino' => 'required|numeric',
            'cor' => 'required|string',
            'recorrencia' => 'required|numeric',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Formatação da data do request em uma data válida
        $exploded_data_inicio = explode('/', $request->input('data_inicio'));
        $data_inicio_reversed = array_reverse($exploded_data_inicio);
        $data_inicio = implode('-', $data_inicio_reversed);

        // Para evitar cruzamento de horários, verificar se existe algum compromisso na mesma data com horário de início maior ou igual ao desejado e horário de término menor ou igual ao desejado
        $compromisso_existente = Compromisso::where('user_id', '=', Auth::id())
            ->where('data_inicio', '=', $data_inicio)
            ->where('horario_inicio', '>=', $request->input('horario_inicio'))
            ->where('horario_termino', '<=', $request->input('horario_termino'))
            ->first();

        if($compromisso_existente){
            return response()->json([
                'errors' => [
                    'data_inicio' => 'Já existe um compromisso cadastrado para a data informada!',
                    // 'data_termino' => 'Já existe um compromisso cadastrado para a data informada!',
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ]);
        }

        // Verificar se a hora de início é maior que a hora de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio > $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser maior que o horário de término!',
                    'horario_termino' => 'O horário de término não pode ser menor que o horário de início!'
                ],
                'status' => 'error'
            ]);
        } elseif($horario_inicio == $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser igual ao horário de término!',
                    'horario_termino' => 'O horário de término não pode ser igual ao horário de início!'
                ],
                'status' => 'error'
            ]);
        }

        $response = [];
        $codigo_compromisso = time();
        switch($request->input('recorrencia')){
            case 0:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_inicio')->toArray();
                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_termino')->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;

                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso = new Compromisso();
                $compromisso->user_id = Auth::id();
                $compromisso->codigo = $codigo_compromisso;
                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->save();

                $response = [
                    'message' => 'Compromisso cadastrado com sucesso!',
                    'status' => 'success',
                    'codigo_compromisso' => $compromisso->codigo,
                ];

                break;
            case 1:
                // Verificar se já existe algum outro compromisso adicionado com o mesmo horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->pluck('horario_inicio')->toArray();
                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->pluck('horario_termino')->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $selected_weekday = strtolower(date('l', strtotime($data_inicio)));

                if($selected_weekday == 'saturday' || $selected_weekday == 'sunday'){
                    $response = [
                        'errors' => [
                            'data_inicio' => 'Válido somente para os dias úteis! Esta data cai em um final de semana...',
                        ],
                        'status' => 'error'
                    ];

                    break;
                }

                $dias_semana = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
                $selected_weekday_index = array_search($selected_weekday, $dias_semana);
                $semana_fatiada = array_slice($dias_semana, $selected_weekday_index);

                for($i = 0; $i < count($semana_fatiada); $i++){
                    $compromisso = new Compromisso();
                    $compromisso->user_id = Auth::id();
                    $compromisso->codigo = $codigo_compromisso;
                    $compromisso->titulo = $request->input('titulo');

                    $date = date('Y-m-d', strtotime($semana_fatiada[$i]));
                    if($semana_fatiada[$i] == $dias_semana[0]){
                        $date = $data_inicio;
                    } else {
                        $day = $data_inicio_reversed[2] + $i;
                        $day = $day < 10 ? '0' . $day : $day;
                        $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $day;

                        // Pegar o ultimo dia do mês em questão
                        $month_last_day = date("t", mktime(0,0,0, $data_inicio_reversed[1], '01', $data_inicio_reversed[0]));
                        if($day > $month_last_day){
                            $diff = $day - $month_last_day;
                            $diff = $diff < 10 ? '0' . $diff : $diff;
                            $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $diff;
                        } else {
                            $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $day;
                        }
                    }

                    $compromisso->data_inicio = $date;
                    $compromisso->data_termino = $date;
                    $compromisso->horario_inicio = $request->input('horario_inicio');
                    $compromisso->horario_termino = $request->input('horario_termino');
                    $compromisso->cor = $request->input('cor');
                    $compromisso->recorrencia = $request->input('recorrencia');
                    $compromisso->save();
                }

                $response = [
                    'message' => 'Compromissos cadastrados com sucesso!',
                    'status' => 'success',
                    'codigo_compromisso' => $compromisso->codigo,
                ];

                break;
            case 2:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_inicio')->toArray();
                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_termino')->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;

                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso = new Compromisso();
                $compromisso->user_id = Auth::id();
                $compromisso->codigo = $codigo_compromisso;
                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->save();

                $response = [
                    'message' => 'Compromisso cadastrado com sucesso!',
                    'status' => 'success',
                    'codigo_compromisso' => $compromisso->codigo,
                ];
                break;
            case 3:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_inicio')->toArray();
                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())->where('data_inicio', '=', $data_inicio)->pluck('horario_termino')->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;

                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso = new Compromisso();
                $compromisso->user_id = Auth::id();
                $compromisso->codigo = $codigo_compromisso;
                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->save();

                $response = [
                    'message' => 'Compromisso cadastrado com sucesso!',
                    'status' => 'success',
                    'codigo_compromisso' => $compromisso->codigo,
                ];
                break;
        }

        return response()->json($response, 200);
    }

    public function updateCompromisso(Request $request, $codigo_compromisso)
    {
        $compromisso = Compromisso::all()->where('codigo', '=', $codigo_compromisso)->first();

        if(!$compromisso){
            return response()->json([
                'message' => 'Compromisso não encontrado!',
                'status' => 'error'
            ], 404);
        }

        $errors = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'data_inicio' => 'required|string',
            'horario_inicio' => 'required|numeric',
            'horario_termino' => 'required|numeric',
            'cor' => 'required|string',
            'recorrencia' => 'required|numeric',
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], 200);
        }

        // Transformar a data de início e término em um formato de data válido
        $exploded_data_inicio = explode('/', $request->input('data_inicio'));
        $data_inicio_reversed = array_reverse($exploded_data_inicio);
        $data_inicio = implode('-', $data_inicio_reversed);

        // Para evitar cruzamento de horários, verificar se existe algum compromisso na mesma data com horário de início maior ou igual ao desejado e horário de término menor ou igual ao desejado
        $compromisso_existente = Compromisso::where('user_id', '=', Auth::id())
            ->where('codigo', '!=', $codigo_compromisso)
            ->where('data_inicio', '=', $data_inicio)
            ->where('horario_inicio', '>=', $request->input('horario_inicio'))
            ->where('horario_termino', '<=', $request->input('horario_termino'))
            ->first();

        if($compromisso_existente){
            return response()->json([
                'errors' => [
                    'data_inicio' => 'Já existe um compromisso cadastrado para a data informada!',
                    'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                    'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                ],
                'status' => 'error'
            ]);
        }

        // Verificar se a hora de início é maior que a hora de término
        $horario_inicio = $request->input('horario_inicio');
        $horario_termino = $request->input('horario_termino');

        if($horario_inicio > $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser maior que o horário de término!',
                    'horario_termino' => 'O horário de término não pode ser menor que o horário de início!'
                ],
                'status' => 'error'
            ]);
        } elseif($horario_inicio == $horario_termino){
            return response()->json([
                'errors' => [
                    'horario_inicio' => 'O horário de início não pode ser igual ao horário de término!',
                    'horario_termino' => 'O horário de término não pode ser igual ao horário de início!'
                ],
                'status' => 'error'
            ]);
        }

        $response = [];
        switch ($request->input('recorrencia')) {
            case 0:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_inicio')
                    ->toArray();

                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_termino')
                    ->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->save();

                $response = [
                    'message' => 'Compromisso atualizado com sucesso!',
                    'status' => 'success',
                ];

                break;
            case 1:
                // Verificar se já existe algum outro compromisso adicionado com o mesmo horário
                $compromissos_existentes = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->where('horario_inicio', '>=', $request->input('horario_inicio'))
                    ->where('horario_termino', '<=', $request->input('horario_termino'));

                if(count($compromissos_existentes) > 0){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                // Verificar se já existe algum outro compromisso adicionado no mesmo horário, mas com código diferente
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->pluck('horario_inicio')
                    ->toArray();
                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->pluck('horario_termino')
                    ->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $selected_weekday = strtolower(date('l', strtotime($data_inicio)));

                if($selected_weekday == 'saturday' || $selected_weekday == 'sunday'){
                    $response = [
                        'errors' => [
                            'data_inicio' => 'Válido somente para os dias úteis! Esta data cai em um final de semana...',
                        ],
                        'status' => 'error'
                    ];

                    break;
                }

                $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())->where('codigo', '=', $codigo_compromisso);

                if(count($compromissos) == 0){
                    $response = [
                        'message' => 'Compromisso não encontrado!',
                        'status' => 'error'
                    ];
                    break;
                }

                $dias_semana = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
                $selected_weekday_index = array_search($selected_weekday, $dias_semana);
                $semana_fatiada = array_slice($dias_semana, $selected_weekday_index);

                if($compromissos->first()->data_inicio == $data_inicio && count($semana_fatiada) == count($compromissos)){
                    foreach($compromissos as $compromisso){
                        $compromisso->titulo = $request->input('titulo');
                        $compromisso->horario_inicio = $horario_inicio;
                        $compromisso->horario_termino = $horario_termino;
                        $compromisso->cor = $request->input('cor');
                        $compromisso->recorrencia = $request->input('recorrencia');
                        $compromisso->save();
                    }

                    $response = [
                        'message' => 'Compromissos atualizados com sucesso!',
                        'status' => 'success',
                        'codigo_compromisso' => $codigo_compromisso,
                    ];

                    break;
                }

                foreach($compromissos as $compromisso){
                    $compromisso->delete();
                }

                for($i = 0; $i < count($semana_fatiada); $i++){
                    $compromisso = new Compromisso();
                    $compromisso->user_id = Auth::id();
                    $compromisso->codigo = $codigo_compromisso;
                    $compromisso->titulo = $request->input('titulo');

                    $date = date('Y-m-d', strtotime($semana_fatiada[$i]));
                    if($semana_fatiada[$i] == $dias_semana[0]){
                        $date = $data_inicio;
                    } else {
                        $day = $data_inicio_reversed[2] + $i;
                        $day = $day < 10 ? '0' . $day : $day;
                        $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $day;

                        // Pegar o ultimo dia do mês em questão
                        $month_last_day = date("t", mktime(0,0,0, $data_inicio_reversed[1], '01', $data_inicio_reversed[0]));
                        if($day > $month_last_day){
                            $diff = $day - $month_last_day;
                            $diff = $diff < 10 ? '0' . $diff : $diff;
                            $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $diff;
                        } else {
                            $date = $data_inicio_reversed[0] . '-' . $data_inicio_reversed[1] . '-' . $day;
                        }
                    }

                    $compromisso->data_inicio = $date;
                    $compromisso->data_termino = $date;
                    $compromisso->horario_inicio = $request->input('horario_inicio');
                    $compromisso->horario_termino = $request->input('horario_termino');
                    $compromisso->cor = $request->input('cor');
                    $compromisso->recorrencia = $request->input('recorrencia');
                    $compromisso->save();
                }

                $response = [
                    'message' => 'Compromissos atualizados com sucesso!',
                    'status' => 'success',
                    'codigo_compromisso' => $codigo_compromisso,
                ];

                break;
            case 2:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_inicio')
                    ->toArray();

                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_termino')
                    ->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->save();

                $response = [
                    'message' => 'Compromisso atualizado com sucesso!',
                    'status' => 'success',
                ];

                break;
            case 3:
                // Verificar se já existe algum outro compromisso adicionado com a mesma data e horário
                $horarios_inicio_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_inicio')
                    ->toArray();

                $horarios_termino_ocupados = Compromisso::all()->where('user_id', '=', Auth::id())
                    ->where('codigo', '!=', $codigo_compromisso)
                    ->where('data_inicio', '=', $data_inicio)
                    ->pluck('horario_termino')
                    ->toArray();

                if(in_array($request->input('horario_inicio'), $horarios_inicio_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_inicio' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                } else if(in_array($request->input('horario_termino'), $horarios_termino_ocupados)){
                    $response = [
                        'errors' => [
                            'horario_termino' => 'Já existe um compromisso cadastrado para o horário informado!',
                        ],
                        'status' => 'error'
                    ];
                    break;
                }

                $compromisso->titulo = $request->input('titulo');
                $compromisso->data_inicio = date($data_inicio);
                $compromisso->data_termino = date($data_inicio);
                $compromisso->horario_inicio = $horario_inicio;
                $compromisso->horario_termino = $horario_termino;
                $compromisso->cor = $request->input('cor');
                $compromisso->recorrencia = $request->input('recorrencia');
                $compromisso->update();

                $response = [
                    'message' => 'Compromisso atualizado com sucesso!',
                    'status' => 'success',
                ];

                break;
        }

        return response()->json($response, 200);
    }

    public function deleteCompromisso($codigo_compromisso)
    {
        $compromissos = Compromisso::all()->where('user_id', '=', Auth::id())->where('codigo', '=', $codigo_compromisso);

        if(count($compromissos) == 0){
            return response()->json([
                'message' => 'Compromisso não encontrado!',
                'status' => 'error'
            ], 404);
        }

        foreach($compromissos as $compromisso){
            $compromisso->delete();
        }

        return response()->json([
            'message' => 'Compromisso excluído com sucesso!',
            'status' => 'success'
        ], 200);
    }
}

<script setup>
import { Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import DangerButton from '@/Components/DangerButton.vue';

const pageProps = defineProps({ paciente: Object });
var paciente = pageProps.paciente

// Forms
const formUpdatePaciente = useForm({
    nome: paciente.nome,
    email: paciente.email,
    whatsapp: paciente.whatsapp,
    recorrencia_consulta: paciente.sessoes[0].recorrencia,
    dia_da_semana: paciente.sessoes[0].dia_da_semana,
    horario_inicio: paciente.sessoes[0].horario_inicio,
    horario_termino: paciente.sessoes[0].horario_termino,
    recorrencia_pagamento: paciente.pagamentos[0].recorrencia,
    ocasiao_pagamento: paciente.pagamentos[0].ocasiao,
    valor_sessao: paciente.pagamentos[0].valor,
    chave_pix: paciente.pagamentos[0].chave_pix,
    automatizar: paciente.automatizado != null ? '1' : '0',
    notificar_sessao: (paciente.notificar_sessao == 1),
    notificar_pagamento: (paciente.notificar_pagamento == 1),
})

const updatePaciente = () => {
    formUpdatePaciente.processing = true

    axios.put(route('api.update.paciente', paciente.id), {
        nome: formUpdatePaciente.nome,
        email: formUpdatePaciente.email,
        whatsapp: formUpdatePaciente.whatsapp,
        recorrencia_consulta: formUpdatePaciente.recorrencia_consulta,
        dia_da_semana: formUpdatePaciente.dia_da_semana,
        horario_inicio: formUpdatePaciente.horario_inicio,
        horario_termino: formUpdatePaciente.horario_termino,
        recorrencia_pagamento: formUpdatePaciente.recorrencia_pagamento,
        ocasiao_pagamento: formUpdatePaciente.ocasiao_pagamento,
        valor_sessao: formUpdatePaciente.valor_sessao,
        chave_pix: formUpdatePaciente.chave_pix,
        automatizar: formUpdatePaciente.automatizar,
        notificar_sessao: formUpdatePaciente.notificar_sessao,
        notificar_pagamento: formUpdatePaciente.notificar_pagamento
    }).then(response => {
        if (response.data.status == 'success') {
            formUpdatePaciente.errors = []

            formUpdatePaciente.nome = response.data.paciente_atualizado.nome
            formUpdatePaciente.email = response.data.paciente_atualizado.email
            formUpdatePaciente.whatsapp = response.data.paciente_atualizado.whatsapp
            formUpdatePaciente.recorrencia_consulta = response.data.paciente_atualizado.sessoes[0].recorrencia
            formUpdatePaciente.dia_da_semana = response.data.paciente_atualizado.sessoes[0].dia_da_semana
            formUpdatePaciente.horario_inicio = response.data.paciente_atualizado.sessoes[0].horario_inicio
            formUpdatePaciente.horario_termino = response.data.paciente_atualizado.sessoes[0].horario_termino
            formUpdatePaciente.recorrencia_pagamento = response.data.paciente_atualizado.pagamentos[0].recorrencia
            formUpdatePaciente.ocasiao_pagamento = response.data.paciente_atualizado.pagamentos[0].ocasiao
            formUpdatePaciente.valor_sessao = response.data.paciente_atualizado.pagamentos[0].valor
            formUpdatePaciente.chave_pix = response.data.paciente_atualizado.pagamentos[0].chave_pix
            formUpdatePaciente.notificar_sessao = response.data.paciente_atualizado.notificar_sessao
            formUpdatePaciente.notificar_pagamento = response.data.paciente_atualizado.notificar_pagamento

            formUpdatePaciente.processing = false
            paciente = response.data.paciente_atualizado
        } else {
            formUpdatePaciente.processing = false
            formUpdatePaciente.errors = response.data.errors
        }
    })
}

// Form's Error Formatter
function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

const deletePacienteAction = {
    processing: false,
    errors: [],
}
const deletePaciente = () => {
    deletePacienteAction.processing = true

    axios.delete(route('api.delete.paciente', paciente.id)).then(response => {
        if (response.data.status == 'success') {
            router.get(route('web.pacientes'))
        } else {
            deletePacienteAction.processing = false
            deletePacienteAction.errors = response.data.errors
        }
    })
}
</script>

<template>
    <AppLayout title="Paciente">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ paciente.nome }}
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="space-y-4 mx-3 sm:mx-0">
                    <div class="flex justify-between">
                        <Link :href="route('web.pacientes')"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 hover:bg-gray-400 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                        </Link>
                    </div>

                    <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-4">
                        <!-- Form Update Paciente -->
                        <form @submit.prevent="updatePaciente" class="space-y-4">
                            <!-- Nome -->
                            <div>
                                <InputLabel for="nome" value="Nome do Paciente (apenas primeiro e último)" />
                                <TextInput id="nome" v-model="formUpdatePaciente.nome" type="text"
                                    class="mt-1 block w-full" required autofocus autocomplete="name" />
                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.nome)" />
                            </div>

                            <!-- Email -->
                            <div>
                                <InputLabel for="email" value="E-mail do Paciente" />
                                <TextInput id="email" v-model="formUpdatePaciente.email" type="email"
                                    class="mt-1 block w-full" autocomplete="email" />
                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.email)" />
                            </div>

                            <!-- Whatsapp -->
                            <div>
                                <InputLabel for="whatsapp" value="Whatsapp do Paciente" />
                                <TextInput id="whatsapp" v-model="formUpdatePaciente.whatsapp" type="text"
                                    class="mt-1 block w-full" required autocomplete="whatsapp"
                                    placeholder="Somente números - ex.: 5511999999999" maxlength="13" />
                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.whatsapp)" />
                            </div>

                            <!-- Recorrência da consulta -->
                            <div>
                                <InputLabel for="recorrencia_consulta" value="Recorrência da consulta" />
                                <select v-model="formUpdatePaciente.recorrencia_consulta"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Semanal</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.recorrencia_consulta)" />
                            </div>

                            <!-- Dia da sessão -->
                            <div>
                                <InputLabel for="dia_da_semana" value="Dia da sessão" />
                                <select v-model="formUpdatePaciente.dia_da_semana"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Segunda-feira</option>
                                    <option value="2">Terça-feira</option>
                                    <option value="3">Quarta-feira</option>
                                    <option value="4">Quinta-feira</option>
                                    <option value="5">Sexta-feira</option>
                                    <option value="6">Sábado</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.dia_da_semana)" />
                            </div>

                            <!-- Horário de início -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="w-full">
                                    <InputLabel for="horario_inicio"
                                        value="Horário de início da sessão (formato 24h)" />
                                    <TextInput id="horario_inicio" v-model="formUpdatePaciente.horario_inicio"
                                        type="text" class="mt-1 block w-full" required autocomplete="horario_inicio"
                                        placeholder="Ex.: 17:00" maxlength="5" />
                                    <InputError class="mt-2"
                                        :message="errorFormat(formUpdatePaciente.errors.horario_inicio)" />
                                </div>

                                <!-- Horário de término -->
                                <div class="w-full">
                                    <InputLabel for="horario_termino"
                                        value="Horário de término da sessão (formato 24h)" />
                                    <TextInput id="horario_termino" v-model="formUpdatePaciente.horario_termino"
                                        type="text" class="mt-1 block w-full" required autocomplete="horario_termino"
                                        placeholder="Ex.: 18:00" maxlength="5" />
                                    <InputError class="mt-2"
                                        :message="errorFormat(formUpdatePaciente.errors.horario_termino)" />
                                </div>
                            </div>

                            <!-- Valor da sessão -->
                            <div>
                                <InputLabel for="valor_sessao" value="Valor da sessão" />
                                <TextInput id="valor_sessao" v-model="formUpdatePaciente.valor_sessao" type="text"
                                    class="mt-1 block w-full" required autocomplete="valor_sessao"
                                    placeholder="Somente o valor - ex.: 100,00" />
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.valor_sessao)" />
                            </div>

                            <!-- Recorrência do pagamento -->
                            <div>
                                <InputLabel for="recorrencia_pagamento" value="Recorrência do pagamento" />
                                <select v-model="formUpdatePaciente.recorrencia_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Por sessão</option>
                                    <option value="2">Mensal</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.recorrencia_pagamento)" />
                            </div>

                            <!-- Ocasião do pagamento -->
                            <div v-if="formUpdatePaciente.recorrencia_pagamento == '1'">
                                <InputLabel for="ocasiao_pagamento" value="Ocasião do pagamento" />
                                <select v-model="formUpdatePaciente.ocasiao_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Antes da sessão</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.ocasiao_pagamento)" />
                            </div>

                            <div v-else>
                                <InputLabel for="ocasiao_pagamento" value="Ocasião do pagamento" />
                                <select v-model="formUpdatePaciente.ocasiao_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Início do mês (mesmo mês das sessões)</option>
                                    <option value="2">Final do mês (mesmo mês das sessões)</option>
                                    <option value="3">Início do mês seguinte</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.ocasiao_pagamento)" />
                            </div>

                            <!-- Chave PIX -->
                            <div>
                                <InputLabel for="chave_pix" value="Chave PIX" />
                                <TextInput id="chave_pix" v-model="formUpdatePaciente.chave_pix" type="text"
                                    class="mt-1 block w-full" required autocomplete="chave_pix"
                                    placeholder="Sua chave PIX para receber os pagamentos" />
                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.chave_pix)" />
                            </div>

                            <!-- Automatizar Paciente -->
                            <div>
                                <InputLabel for="automatizar"
                                    value="Gostaria de adicionar esse(a) paciente à automação?" />
                                <select v-model="formUpdatePaciente.automatizar"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="0">Não</option>
                                    <option value="1">Sim</option>
                                </select>
                                <InputError class="mt-2"
                                    :message="errorFormat(formUpdatePaciente.errors.automatizar)" />
                            </div>


                            <div v-if="formUpdatePaciente.automatizar == '1'" class="space-y-4">
                                <InputLabel for="automatizar" value="O que gostaria que a automação fizesse?" />
                                <!--Notificar Sessões-->
                                <div class="mt-5">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input v-model="formUpdatePaciente.notificar_sessao" type="checkbox"
                                            class="sr-only peer">
                                        <div
                                            class="relative w-11 h-6 bg-gray-200 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                        </div>
                                        <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Confirmar sessão 24h antes</span>
                                    </label>
                                    <InputError class="mt-2"
                                        :message="errorFormat(formUpdatePaciente.errors.notificar_sessao)" />
                                </div>

                                <!--Lmebrete Pagamento-->
                                <div>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input v-model="formUpdatePaciente.notificar_pagamento" type="checkbox"
                                            class="sr-only peer">
                                        <div
                                            class="relative w-11 h-6 bg-gray-200 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                        </div>
                                        <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Enviar os lembretes de pagamento aos pacientes</span>
                                    </label>
                                    <InputError class="mt-2"
                                        :message="errorFormat(formUpdatePaciente.errors.notificar_pagamento)" />
                                </div>
                                <!--Lmebrete Pagamento-->
                            </div>


                            <div class="flex items-center justify-end mt-4">
                                <AuraRegularButton :type="'submit'" class="ms-4"
                                    :class="{ 'opacity-25': formUpdatePaciente.processing }"
                                    :disabled="formUpdatePaciente.processing">
                                    Atualizar
                                </AuraRegularButton>
                            </div>
                        </form>

                        <hr>

                        <!-- Delete Paciente -->
                        <form @submit.prevent="deletePaciente" class="space-y-4">
                            <!-- Aviso -->
                            <p>
                                <span class="text-red-500">Atenção:</span> Ao excluir o paciente, todas as informações
                                relacionadas a ele serão apagadas. Esta ação não pode ser desfeita.
                            </p>
                            <div class="flex items-center justify-end mt-4">
                                <DangerButton :type="'submit'" class="ms-4"
                                    :class="{ 'opacity-25': deletePacienteAction.processing }"
                                    :disabled="deletePacienteAction.processing">
                                    Excluir Paciente
                                </DangerButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

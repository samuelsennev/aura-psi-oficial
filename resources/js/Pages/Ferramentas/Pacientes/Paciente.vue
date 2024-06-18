<script setup>
import { onBeforeUnmount } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import SessaoView from '@/Components/Pacientes/Sessoes/SessaoView.vue';
import Anotacoes from '@/Components/Pacientes/AnotacoesGerais/Anotacoes.vue';

const pageProps = defineProps({paciente: Object});
var paciente = pageProps.paciente
const sessoes = paciente.sessoes

// var idade_paciente = calcularIdade()

// General Functions
function showCard(card_name){
    const cards = document.getElementById('cards').children
    const buttons = document.getElementById('info_buttons').children

    for (let index = 0; index < cards.length; index++) {
        const card = cards[index];
        const button = buttons[index];
        var current_showing = null

        if(!card.classList.contains('hidden')){
            current_showing = card

            card.classList.add('opacity-0')

            setTimeout(() => {
                card.classList.remove('opacity-0')
                card.classList.add('hidden')
            }, 300)

            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-400', 'hover:bg-gray-200')
        } else if(card.id == 'card_'+card_name){
            setTimeout(() => {
                card.classList.remove('hidden')
            }, 300)

            button.classList.replace('text-gray-500', 'text-white')
            button.classList.add('bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-gray-200', 'hover:bg-indigo-400')
        } else {
            card.classList.add('hidden')
            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('text-white', 'bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-400', 'hover:bg-gray-200')
        }
    }
}

// Forms
const formUpdatePaciente = useForm({
    nome: paciente.nome,
    email: paciente.email,
    whatsapp: paciente.whatsapp,
    recorrencia_consulta: paciente.recorrencia_consulta,
    dia_da_semana: paciente.dia_da_semana,
    horario_inicio: paciente.horario_inicio,
    horario_termino: paciente.horario_termino,
    recorrencia_pagamento: paciente.recorrencia_pagamento,
    ocasiao_pagamento: paciente.ocasiao_pagamento,
    valor_sessao: paciente.valor_sessao,
    tipo_chave_pix: paciente.tipo_chave_pix,
    chave_pix: paciente.chave_pix,
})

const formDeletePaciente = useForm({
    motivo_exclusao: '',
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
        tipo_chave_pix: formUpdatePaciente.tipo_chave_pix,
        chave_pix: formUpdatePaciente.chave_pix,
    }).then(response => {
        if(response.data.status == 'success'){
            formUpdatePaciente.errors = []

            formUpdatePaciente.nome = response.data.paciente_atualizado.nome
            formUpdatePaciente.email = response.data.paciente_atualizado.email
            formUpdatePaciente.whatsapp = response.data.paciente_atualizado.whatsapp
            formUpdatePaciente.recorrencia_consulta = response.data.paciente_atualizado.recorrencia_consulta
            formUpdatePaciente.dia_da_semana = response.data.paciente_atualizado.dia_da_semana
            formUpdatePaciente.horario_inicio = response.data.paciente_atualizado.horario_inicio
            formUpdatePaciente.horario_termino = response.data.paciente_atualizado.horario_termino
            formUpdatePaciente.recorrencia_pagamento = response.data.paciente_atualizado.recorrencia_pagamento
            formUpdatePaciente.ocasiao_pagamento = response.data.paciente_atualizado.ocasiao_pagamento
            formUpdatePaciente.valor_sessao = response.data.paciente_atualizado.valor_sessao
            formUpdatePaciente.tipo_chave_pix = response.data.paciente_atualizado.tipo_chave_pix
            formUpdatePaciente.chave_pix = response.data.paciente_atualizado.chave_pix

            formUpdatePaciente.processing = false

            paciente = response.data.paciente_atualizado
            // idade_paciente = calcularIdade()
        } else {
            formUpdatePaciente.processing = false
            formUpdatePaciente.errors = response.data.errors
        }
    })
}

const showDeleteForm = () => {
    var sessao_excluir = document.getElementById('sessao_excluir_paciente');
    var form_excluir = document.getElementById('card_deletar_paciente');

    sessao_excluir.classList.add('transition', 'duration-300', 'opacity-0')

    setTimeout(() => {
        sessao_excluir.classList.add('hidden')

        sessao_excluir.classList.remove('transition', 'duration-300', 'opacity-0')
        form_excluir.classList.remove('hidden')
    }, 301)
}

const closeDeleteForm = () => {
    var sessao_excluir = document.getElementById('sessao_excluir_paciente');
    var form_excluir = document.getElementById('card_deletar_paciente');

    form_excluir.classList.add('transition', 'duration-300', 'opacity-0')

    setTimeout(() => {
        form_excluir.classList.add('hidden')

        form_excluir.classList.remove('transition', 'duration-300', 'opacity-0')
        sessao_excluir.classList.remove('hidden')
    }, 301)
}

const deletePaciente = () => {
    axios.post(route('api.delete.paciente', paciente.id), {
        motivo_exclusao: formDeletePaciente.motivo_exclusao
    }).then(response => {
        if(response.data.status == 'success'){
            router.get(route('web.pacientes'))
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

onBeforeUnmount(() => {
    showCard('sessoes')
})
</script>

<template>
    <AppLayout title="Paciente">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ paciente.nome }}
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="space-y-4 mx-3 sm:mx-0">
                    <div class="flex justify-between">
                        <Link :href="route('web.pacientes')"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 hover:bg-gray-400 transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </Link>
                    </div>

                    <div class="w-full grid grid-cols-5 gap-4">
                        <!-- Sidebar -->
                        <div class="w-full col-span-1 space-y-4">
                            <!-- Botôes dos cards -->
                            <div class="w-full space-y-2" id="info_buttons">
                                <button id="button_sessoes" @click="showCard('sessoes')"
                                    class="w-full text-white bg-aura shadow-md rounded-xl p-2 hover:bg-indigo-400 hover:shadow-none transition duration-300">
                                    <p class="w-full text-sm sm:text-md">Sessões</p>
                                </button>
                                <button id="button_anotacoes" @click="showCard('anotacoes')"
                                    class="w-full rounded-xl text-gray-500 p-2 hover:bg-gray-300 transition duration-300">
                                    <p class="w-full text-sm sm:text-md">Anotações</p>
                                </button>
                                <button id="button_informacoes" @click="showCard('detalhes')"
                                    class="w-full rounded-xl text-gray-500 p-2 hover:bg-gray-300 transition duration-300">
                                    <p class="w-full text-sm sm:text-md">Detalhes</p>
                                </button>
                            </div>
                        </div>

                        <!-- Content showing -->
                        <div class="w-full p-4 bg-white rounded-2xl shadow-md col-span-4 space-y-6 transition duration-300">
                            <div class="w-full flex flex-col" id="cards">
                                <!-- Sessões -->
                                <SessaoView :sessoes="sessoes" :id_paciente="paciente.id"/>

                                <!-- Anotações -->
                                <Anotacoes :anotacoes="paciente.anotacoes" :id_paciente="paciente.id"/>

                                <!-- Card Detalhes -->
                                <div class="w-full hidden space-y-4 transition duration-300" id="card_detalhes">
                                    <!-- Form Update Paciente -->
                                    <form @submit.prevent="updatePaciente" class="space-y-4">
                                        <!-- Nome -->
                                        <div>
                                            <InputLabel for="nome" value="Nome do Paciente" />
                                            <TextInput
                                                id="nome"
                                                v-model="formUpdatePaciente.nome"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autofocus
                                                autocomplete="name"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.nome)" />
                                        </div>

                                        <!-- Recorrência da consulta -->
                                        <div class="mt-4">
                                            <InputLabel for="recorrencia_consulta" value="Recorrência da consulta" />
                                            <select v-model="formUpdatePaciente.recorrencia_consulta" class="w-full rounded-xl bg-gray-200 border-none">
                                                <option value="1">Semanal</option>
                                                <option value="2">Quinzenal</option>
                                            </select>
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.recorrencia_consulta)" />
                                        </div>

                                        <!-- Dia da sessão -->
                                        <div class="mt-4">
                                            <InputLabel for="dia_da_semana" value="Dia da sessão" />
                                            <select v-model="formUpdatePaciente.dia_da_semana" class="w-full rounded-xl bg-gray-200 border-none">
                                                <option value="1">Segunda-feira</option>
                                                <option value="2">Terça-feira</option>
                                                <option value="3">Quarta-feira</option>
                                                <option value="4">Quinta-feira</option>
                                                <option value="5">Sexta-feira</option>
                                                <option value="6">Sábado</option>
                                            </select>
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.dia_da_semana)" />
                                        </div>

                                        <!-- Horário de início -->
                                        <div class="mt-4 grid grid-cols-2 gap-4">
                                            <div class="w-full">
                                                <InputLabel for="horario_inicio" value="Horário de início da sessão (formato 24h)" />
                                                <TextInput
                                                    id="horario_inicio"
                                                    v-model="formUpdatePaciente.horario_inicio"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    required
                                                    autofocus
                                                    autocomplete="horario_inicio"
                                                    placeholder="Ex.: 17:00"
                                                    maxlength="5"
                                                />
                                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.horario_inicio)" />
                                            </div>

                                            <!-- Horário de término -->
                                            <div class="w-full">
                                                <InputLabel for="horario_termino" value="Horário de término da sessão (formato 24h)" />
                                                <TextInput
                                                    id="horario_termino"
                                                    v-model="formUpdatePaciente.horario_termino"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    required
                                                    autofocus
                                                    autocomplete="horario_termino"
                                                    placeholder="Ex.: 18:00"
                                                    maxlength="5"
                                                />
                                                <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.horario_termino)" />
                                            </div>
                                        </div>

                                        <!-- Valor da sessão -->
                                        <div class="mt-4">
                                            <InputLabel for="valor_sessao" value="Valor da sessão" />
                                            <TextInput
                                                id="valor_sessao"
                                                v-model="formUpdatePaciente.valor_sessao"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autofocus
                                                autocomplete="valor_sessao"
                                                placeholder="Somente o valor - ex.: 100,00"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.valor_sessao)" />
                                        </div>

                                        <div class="flex items-center justify-end mt-4">
                                            <AuraRegularButton :type="'submit'" class="ms-4" :class="{ 'opacity-25': formUpdatePaciente.processing }" :disabled="formUpdatePaciente.processing">
                                                Atualizar
                                            </AuraRegularButton>
                                        </div>
                                    </form>
                                    <hr>

                                    <!-- Section Excluir Paciente -->
                                    <div class="w-full space-y-4" id="sessao_excluir_paciente">
                                        <p class="w-full font-bold text-black">Excluir paciente</p>
                                        <p class="w-full text-gray-500">
                                            Antes de excluir {{ paciente.nome.split(' ')[0] }},
                                            gostaríamos que soubesse que todas as outras informações vinculadas à essa pessoa também serão excluídas.
                                            Portanto, certifique-se de que este(a) paciente está elegível para a remoção ou não.
                                        </p>
                                        <div class="flex items-center justify-end">
                                            <DangerButton @click="showDeleteForm">
                                                Excluir paciente
                                            </DangerButton>
                                        </div>
                                    </div>
                                    <div class="hidden w-full" id="card_deletar_paciente">
                                        <div class="w-full flex justify-end">
                                            <button @click="closeDeleteForm"
                                                class="rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                                                id="botao_fechar_anotacoes">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke-width="1.5"
                                                    stroke="currentColor"
                                                    class="w-5 h-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <form @submit.prevent="deletePaciente" class="space-y-4">
                                            <div>
                                                <InputLabel for="motivo_exclusao" value="Qual o motivo da exclusão?" />
                                                <TextInput
                                                    id="motivo_exclusao"
                                                    v-model="formDeletePaciente.motivo_exclusao"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    required
                                                    autocomplete="name"
                                                />
                                                <InputError class="mt-2" :message="errorFormat(formDeletePaciente.errors.motivo_exclusao)" />
                                            </div>
                                            <div class="flex items-center justify-end">
                                                <DangerButton :type="'submit'">
                                                    Excluir paciente
                                                </DangerButton>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

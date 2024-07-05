<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';

const props = defineProps({
    pacientes: Object
})

var loadedPacientes = ref(Object.values(props.pacientes))

const form = useForm({
    nome: '',
    email: '',
    whatsapp: '',
    recorrencia_consulta: '0',
    dia_da_semana: '',
    horario_inicio: '',
    horario_termino: '',
    valor_sessao: '',
    recorrencia_pagamento: '1',
    ocasiao_pagamento: '',
    chave_pix: '',
    automatizar: '0',
    notificar_sessao: false,
    notificar_pagamento: false
});

function showForm() {
    let child_cards = document.getElementById('cards').children
    var index_of_current_showing_card = null
    var current_showing_card = null

    var index_of_hidden_card = null
    var hidden_card = null

    for (var i = 0; i < child_cards.length; i++) {
        if (!child_cards[i].classList.contains('hidden')) {
            index_of_current_showing_card = i
        } else {
            index_of_hidden_card = i
        }
    }

    current_showing_card = child_cards[index_of_current_showing_card]
    hidden_card = child_cards[index_of_hidden_card]

    current_showing_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

    setTimeout(() => {
        current_showing_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
        current_showing_card.classList.add('hidden')

        hidden_card.classList.remove('hidden')
    }, 300);
}

function closeForm() {
    let child_cards = document.getElementById('cards').children
    var index_of_current_showing_card = null
    var current_showing_card = null

    var index_of_hidden_card = null
    var hidden_card = null

    for (var i = 0; i < child_cards.length; i++) {
        if (!child_cards[i].classList.contains('hidden')) {
            index_of_current_showing_card = i
        } else {
            index_of_hidden_card = i
        }
    }

    current_showing_card = child_cards[index_of_current_showing_card]
    hidden_card = child_cards[index_of_hidden_card]

    current_showing_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

    setTimeout(() => {
        current_showing_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
        current_showing_card.classList.add('hidden')

        hidden_card.classList.remove('hidden')
    }, 300);
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

const submit = () => {
    form.processing = true

    axios.post(route('api.add.paciente'), {
        nome: form.nome,
        email: form.email,
        whatsapp: form.whatsapp,
        recorrencia_consulta: form.recorrencia_consulta,
        dia_da_semana: form.dia_da_semana,
        horario_inicio: form.horario_inicio,
        horario_termino: form.horario_termino,
        valor_sessao: form.valor_sessao,
        recorrencia_pagamento: form.recorrencia_pagamento,
        ocasiao_pagamento: form.ocasiao_pagamento,
        chave_pix: form.chave_pix,
        automatizar: form.automatizar,
        notificar_sessao: form.notificar_sessao,
        notificar_pagamento: form.notificar_pagamento
    }).then(response => {
        if (response.data.status == 'success') {
            loadedPacientes.value[loadedPacientes.value.length] = response.data.novo_paciente
            form.errors = []
            form.reset()
            form.processing = false
            closeForm()
        } else {
            form.errors = response.data.errors
            form.processing = false
        }
    })
};
</script>

<template>
    <AppLayout title="Pacientes">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Seus Pacientes
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" id="cards">

                <div class="space-y-4" id="card_listagem_pacientes">
                    <div class="flex justify-end mx-3">
                        <AuraRegularButton @click="showForm()">
                            <p>Adicionar Paciente</p>
                        </AuraRegularButton>
                    </div>
                    <div v-if="loadedPacientes.length > 0" class="grid sm:grid-cols-3 grid-cols-1 gap-3 mx-3 sm:mx-0">
                        <a v-for="paciente in loadedPacientes" :key="paciente"
                            :href="route('web.paciente', paciente.id)"
                            class="bg-white shadow-md rounded-2xl sm:mx-0 p-2 hover:bg-gray-200 hover:shadow-none transition duration-300">
                            <div class="w-full flex flex-row justify-start items-center space-x-4">
                                <img src="../../../../../public/icons/default_no_gender.jpg" alt="pacientes"
                                    class="h-12 w-12 rounded-xl inline-block object-cover flex-shrink-0">
                                <p>{{ paciente.nome }}</p>
                            </div>
                        </a>
                    </div>
                    <div v-else class="mx-3">
                        <p class="w-full mt-8 text-center">Você ainda não possui pacientes adicionados <br> :(</p>
                    </div>
                </div>

                <div class="hidden max-w-2xl mx-auto space-y-3" id="card_adicionar_paciente">
                    <button @click="closeForm()" class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 mx-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    <form @submit.prevent="submit" class="space-y-4 bg-white rounded-2xl shadow-md p-4 mx-3">
                        <!-- Nome -->
                        <div>
                            <InputLabel for="nome" value="Nome do Paciente (apenas primeiro e último)" />
                            <TextInput id="nome" v-model="form.nome" type="text" class="mt-1 block w-full" required
                                autofocus autocomplete="name" />
                            <InputError class="mt-2" :message="errorFormat(form.errors.nome)" />
                        </div>

                        <!-- Email -->
                        <div>
                            <InputLabel for="email" value="E-mail do Paciente (Opcional)" />
                            <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" autofocus
                                autocomplete="email" />
                            <InputError class="mt-2" :message="errorFormat(form.errors.email)" />
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 ">
                            <!-- Whatsapp -->
                            <div>
                                <InputLabel for="whatsapp" value="Whatsapp do Paciente" />
                                <TextInput id="whatsapp" v-model="form.whatsapp" type="text" class="mt-1 block w-full"
                                    required autofocus autocomplete="whatsapp" placeholder="Somente números"
                                    maxlength="13" />
                                <InputError class="mt-2" :message="errorFormat(form.errors.whatsapp)" />
                            </div>

                            <!-- Recorrência da consulta -->
                            <div>
                                <InputLabel for="recorrencia_consulta" value="Recorrência da consulta" />
                                <select v-model="form.recorrencia_consulta"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Semanal</option>
                                </select>
                                <InputError class="mt-2" :message="errorFormat(form.errors.recorrencia_consulta)" />
                            </div>
                            <!-- Dia da sessão -->
                            <div>
                                <InputLabel for="dia_da_semana" value="Dia da sessão" />
                                <select v-model="form.dia_da_semana" class="w-full rounded-xl bg-gray-200 border-none">
                                    <option value="1">Segunda-feira</option>
                                    <option value="2">Terça-feira</option>
                                    <option value="3">Quarta-feira</option>
                                    <option value="4">Quinta-feira</option>
                                    <option value="5">Sexta-feira</option>
                                    <option value="6">Sábado</option>
                                </select>
                                <InputError class="mt-2" :message="errorFormat(form.errors.dia_da_semana)" />
                            </div>
                        </div>


                        <!-- Horário de início/término -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 ">
                            <div class="w-full">
                                <InputLabel for="horario_inicio" value="Horário de início da sessão (formato 24h)" />
                                <TextInput id="horario_inicio" v-model="form.horario_inicio" type="text"
                                    class="mt-1 block w-full" required autofocus autocomplete="horario_inicio"
                                    placeholder="Ex.: 17:00" maxlength="5" />
                                <InputError class="mt-2" :message="errorFormat(form.errors.horario_inicio)" />
                            </div>

                            <!-- Horário de término -->
                            <div class="w-full">
                                <InputLabel for="horario_termino" value="Horário de término da sessão (formato 24h)" />
                                <TextInput id="horario_termino" v-model="form.horario_termino" type="text"
                                    class="mt-1 block w-full" required autofocus autocomplete="horario_termino"
                                    placeholder="Ex.: 18:00" maxlength="5" />
                                <InputError class="mt-2" :message="errorFormat(form.errors.horario_termino)" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Valor da sessão -->
                            <div>
                                <InputLabel for="valor_sessao" value="Valor da sessão" />
                                <TextInput id="valor_sessao" v-model="form.valor_sessao" type="text"
                                    class="mt-1 block w-full" required autofocus autocomplete="valor_sessao"
                                    placeholder="Somente o valor - ex.: 100,00" />
                                <InputError class="mt-2" :message="errorFormat(form.errors.valor_sessao)" />
                            </div>

                            <!-- Recorrência do pagamento -->
                            <div>
                                <InputLabel for="recorrencia_pagamento" value="Recorrência do pagamento" />
                                <select v-model="form.recorrencia_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Por sessão</option>
                                    <option value="2">Mensal</option>
                                </select>
                                <InputError class="mt-2" :message="errorFormat(form.errors.recorrencia_pagamento)" />
                            </div>
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Ocasião do pagamento -->
                            <div v-if="form.recorrencia_pagamento == '1'">
                                <InputLabel for="ocasiao_pagamento" value="Ocasião do pagamento" />
                                <select v-model="form.ocasiao_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Antes da sessão</option>
                                </select>
                                <InputError class="mt-2" :message="errorFormat(form.errors.ocasiao_pagamento)" />
                            </div>

                            <div v-else>
                                <InputLabel for="ocasiao_pagamento" value="Ocasião do pagamento" />
                                <select v-model="form.ocasiao_pagamento"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                    <option value="1">Início do mês (mesmo mês das sessões)</option>
                                    <option value="2">Final do mês (mesmo mês das sessões)</option>
                                    <option value="3">Início do mês seguinte</option>
                                </select>
                                <InputError class="mt-2" :message="errorFormat(form.errors.ocasiao_pagamento)" />
                            </div>

                            <!-- Chave PIX -->
                            <div>
                                <InputLabel for="chave_pix" value="Chave PIX" />
                                <TextInput id="chave_pix" v-model="form.chave_pix" type="text" class="mt-1 block w-full"
                                    autofocus required autocomplete="chave_pix"
                                    placeholder="Sua chave PIX para receber os pagamentos" />
                                <InputError class="mt-2" :message="errorFormat(form.errors.chave_pix)" />
                            </div>
                        </div>




                        <hr>
                        <!-- Automatizar Paciente -->
                        <div class="my-5">
                            <InputLabel for="automatizar" value="Gostaria de adicionar esse(a) paciente à automação?" />
                            <select v-model="form.automatizar" class="w-full mt-1 rounded-xl bg-gray-200 border-none">
                                <option value="0">Não</option>
                                <option value="1">Sim</option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(form.errors.automatizar)" />
                        </div>

                        <div>
                            <!--Notificar Sessões-->
                            <div class="mt-5">

                                <label class="inline-flex items-center cursor-pointer">
                                    <input v-model="form.notificar_sessao" type="checkbox" value=""
                                        class="sr-only peer">
                                    <div
                                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                    </div>
                                    <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Enviar
                                        alerta de
                                        confirmação de sessão para o paciente?</span>
                                </label>
                                <InputError class="mt-2" :message="errorFormat(form.errors.notificar_sessao)" />

                            </div>


                            <!--Lmebrete Pagamento-->
                            <div class="my-3">

                                <label class="inline-flex items-center cursor-pointer">
                                    <input v-model="form.notificar_pagamento" type="checkbox" value=""
                                        class="sr-only peer">
                                    <div
                                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                    </div>
                                    <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Enviar
                                        lembrete de
                                        pagamento para o paciente?</span>
                                </label>
                                <InputError class="mt-2" :message="errorFormat(form.errors.notificar_pagamento)" />
                            </div>
                        </div>


                        <div class="flex items-center justify-end mt-4">
                            <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing">
                                Adicionar
                            </AuraRegularButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

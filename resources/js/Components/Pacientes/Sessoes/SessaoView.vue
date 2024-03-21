<script setup>
import { router, useForm } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import CardSessao from '@/Components/Pacientes/Sessoes/CardSessao.vue';
import axios from 'axios';

const props = defineProps({
    id_paciente: Number,
    sessoes: Object
})

var sessoes = props.sessoes.sort((a, b) => {
    return new Date(b.created_at) - new Date(a.created_at)
})

const formSessao = useForm({titulo: '', processing: false, errors: {}})

const submitSessao = () => {
    formSessao.processing = true

    axios.post(route('api.add.sessao', {id_paciente: props.id_paciente}), {
        titulo: formSessao.titulo
    })
    .then(response => {
        if(response.data.status == 'success'){
            formSessao.processing = false
            formSessao.reset()
            closeForm('sessoes')
            sessoes.unshift(response.data.sessao_adicionada)
        } else {
            formSessao.processing = false
            formSessao.errors = response.data.errors
        }
    })
    .finally(() => {
        formSessao.processing = false
    })
}

function showForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let botao_abrir = document.getElementById('botao_abrir_' + form_sufix)
    let botao_fechar = document.getElementById('botao_fechar_' + form_sufix)

    botao_abrir.classList.add('opacity-0')

    setTimeout(() => {
        botao_abrir.classList.add('hidden')
        botao_abrir.classList.remove('opacity-0')

        botao_fechar.classList.remove('hidden')
        form.classList.remove('hidden')
    }, 301)
}

function closeForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let botao_abrir = document.getElementById('botao_abrir_' + form_sufix)
    let botao_fechar = document.getElementById('botao_fechar_' + form_sufix)

    form.classList.add('opacity-0', 'transition', 'duration-300')
    botao_fechar.classList.add('opacity-0')

    setTimeout(() => {
        form.classList.add('hidden')
        botao_fechar.classList.add('hidden')

        form.classList.remove('opacity-0', 'transition', 'duration-300')
        botao_fechar.classList.remove('opacity-0')

        botao_abrir.classList.remove('hidden')
    }, 301)
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}
</script>

<template>
    <div class="space-y-4 transition duration-300" id="card_sessoes">
        <div class="w-full space-y-4">
            <div class="w-full flex justify-end">
                <AuraRegularButton @click="showForm('sessoes')" id="botao_abrir_sessoes">
                    <p>Nova Sessão</p>
                </AuraRegularButton>

                <button @click="closeForm('sessoes')"
                    class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                    id="botao_fechar_sessoes">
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

            <!-- Form Add Sessão -->
            <div class="w-full hidden" id="form_sessoes">
                <form @submit.prevent="submitSessao" class="w-full space-y-4">
                    <div>
                        <InputLabel for="sessao" value="Título"/>
                        <TextInput
                            id="sessao"
                            class="mt-1 block w-full text-sm sm:text-base"
                            type="text"
                            required
                            autofocus
                            placeholder="Como gostaria de se referir à essa sessão?"
                            v-model="formSessao.titulo"
                        />

                        <InputError class="mt-2" :message="errorFormat(formSessao.errors.titulo)" />
                    </div>
                    <div class="w-full flex justify-end">
                        <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formSessao.processing }" :disabled="formSessao.processing">
                            <p>Criar Sessão</p>
                        </AuraRegularButton>
                    </div>
                </form>
            </div>

            <CardSessao v-for="sessao in sessoes" :key="sessao" :sessao="sessao" :id_paciente="id_paciente"/>
        </div>
    </div>
</template>

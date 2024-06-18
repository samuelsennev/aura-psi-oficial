<script setup>
import { useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import Anotacao from '@/Components/Pacientes/AnotacoesGerais/Anotacao.vue';
import axios from 'axios';

const props = defineProps({
    anotacoes: Object,
    id_paciente: Number
})

var anotacoes = props.anotacoes

anotacoes.sort((a, b) => {
    return new Date(b.created_at) - new Date(a.created_at)
})

const formAnotacao = useForm({conteudo_anotacao: '', processing: false})

function showForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let area_informacoes_adicionadas = document.getElementById(form_sufix + '_adicionadas')
    let botao_abrir = document.getElementById('botao_abrir_' + form_sufix)
    let botao_fechar = document.getElementById('botao_fechar_' + form_sufix)

    botao_abrir.classList.add('opacity-0')
    area_informacoes_adicionadas.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        area_informacoes_adicionadas.classList.add('hidden')
        area_informacoes_adicionadas.classList.remove('opacity-0', 'transition', 'duration-300')

        botao_abrir.classList.add('hidden')
        botao_abrir.classList.remove('opacity-0')

        botao_fechar.classList.remove('hidden')
        form.classList.remove('hidden')
    }, 301)
}

function closeForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let area_informacoes_adicionadas = document.getElementById(form_sufix + '_adicionadas')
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
        area_informacoes_adicionadas.classList.remove('hidden')
    }, 301)
}

// Forms Submition Actions
const submitAnotacoes = () => {
    axios.post(route('api.add.anotacao', props.id_paciente), {
        conteudo_anotacao: formAnotacao.conteudo_anotacao
    }).then(response => {
        if(response.data.status == 'success'){
            anotacoes.push(response.data.anotacao_adicionada)
            closeForm('anotacoes')
            formAnotacao.errors = []
            formAnotacao.reset()
        } else {
            formAnotacao.errors = repsonse.data.errors
        }
    })
}

const anotacaoUpdatedHandler = (anotacao_atualizada) => {
    for(var i = 0; i < anotacoes.length; i++){
        if(anotacoes[i].id == anotacao_atualizada.id){
            anotacoes[i].conteudo_anotacao = anotacao_atualizada.conteudo_anotacao
        }
    }
}

const anotacaoDeletedHandler = (anotacao_excluida) => {
    var index = Object.values(anotacoes).indexOf(anotacao_excluida)
    anotacoes.splice(index, 1)
}

// Form's Error Formatter
function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}
</script>

<template>
    <div class="space-y-4 hidden transition duration-300" id="card_anotacoes">
        <div class="w-full space-y-4">
            <div class="w-full flex justify-between">
                <p class="font-bold text-lg text-black">Suas Anotações</p>

                <AuraRegularButton @click="showForm('anotacoes')" id="botao_abrir_anotacoes">
                    <p>Nova Anotação</p>
                </AuraRegularButton>

                <button @click="closeForm('anotacoes')"
                    class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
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
        </div>

        <!-- Form Anotações -->
        <div class="w-full hidden bg-white rounded-2xl p-3 border" id="form_anotacoes">
            <form @submit.prevent="submitAnotacoes" class="w-full space-y-4">
                <div>
                    <InputLabel for="anotacao" value="Nova anotação"/>
                    <TextInput
                        id="anotacao"
                        class="mt-1 block w-full"
                        type="text"
                        required
                        autofocus
                        v-model="formAnotacao.conteudo_anotacao"
                    />

                    <InputError class="mt-2" :message="errorFormat(formAnotacao.errors.conteudo_anotacao)" />
                </div>
                <div class="w-full flex justify-end">
                    <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAnotacao.processing }" :disabled="formAnotacao.processing">
                        <p>Salvar Anotação</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>

        <!-- Stored Anotações -->
        <div class="w-full space-y-2" id="anotacoes_adicionadas">
            <ul v-if="anotacoes.length > 0" class="w-full space-y-1">
                <Anotacao @updated="anotacaoUpdatedHandler" @deleted="anotacaoDeletedHandler" v-for="nota in anotacoes" :key="nota" :anotacao="nota"/>
            </ul>
            <div v-else>
                <p class="w-full text-center text-gray-600">Você ainda não adicionou uma anotação :(</p>
            </div>
        </div>
    </div>
</template>

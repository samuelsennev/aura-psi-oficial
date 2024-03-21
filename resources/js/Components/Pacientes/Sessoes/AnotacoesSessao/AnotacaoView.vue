<script setup>
import { useForm } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import CardAnotacao from '@/Components/Pacientes/Sessoes/AnotacoesSessao/CardAnotacao.vue';
import axios from 'axios';

const props = defineProps({
    id_sessao: Number,
    anotacoes: Object
})

var loaded_anotacoes = props.anotacoes

const formAnotacaoSessao = useForm({conteudo_anotacao: '', processing: false})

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

const submitAnotacoesSessao = () => {
    formAnotacaoSessao.processing = true

    axios.post(route('api.add.anotacao.sessao', props.id_sessao), {
        conteudo_anotacao: formAnotacaoSessao.conteudo_anotacao
    })
    .then(response => {
        if(response.data.status == 'success'){
            formAnotacaoSessao.reset()
            closeForm('anotacoes_sessao')
            loaded_anotacoes.unshift(response.data.anotacao_adicionada)
        }
    })
    .finally(() => {
        formAnotacaoSessao.processing = false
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

function handleAnotacaoExcluida(anotacao_excluida){
    const index = loaded_anotacoes.findIndex(anotacao => anotacao.id == anotacao_excluida.id)
    loaded_anotacoes.splice(index, 1)
}
</script>

<template>
    <div class="w-full space-y-2">
        <div class="w-full flex justify-end">
            <AuraRegularButton @click="showForm('anotacoes_sessao')" id="botao_abrir_anotacoes_sessao">
                <p>Nova Anotação</p>
            </AuraRegularButton>

            <button @click="closeForm('anotacoes_sessao')"
                class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                id="botao_fechar_anotacoes_sessao">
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

        <!-- Form Add Anotações da Sessão -->
        <div class="w-full hidden" id="form_anotacoes_sessao">
            <form @submit.prevent="submitAnotacoesSessao" class="w-full space-y-4">
                <div>
                    <InputLabel for="anotacao" value="Nova anotação"/>
                    <TextInput
                        id="anotacao"
                        class="mt-1 block w-full"
                        type="text"
                        required
                        autofocus
                        v-model="formAnotacaoSessao.conteudo_anotacao"
                    />

                    <InputError class="mt-2" :message="errorFormat(formAnotacaoSessao.errors.conteudo_anotacao)" />
                </div>
                <div class="w-full flex justify-end">
                    <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAnotacaoSessao.processing }" :disabled="formAnotacaoSessao.processing">
                        <p>Salvar Anotação</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>

        <!-- Stored Anotações -->
        <div class="w-full space-y-2" id="anotacoes_sessao_adicionadas">
            <p class="font-bold text-black">Anotações da Sessão</p>

            <!-- Anotações -->
            <div v-if="loaded_anotacoes.length > 0" class="space-y-3">
                <CardAnotacao v-for="anotacao in loaded_anotacoes" :key="anotacao" :anotacao="anotacao" @deleted="handleAnotacaoExcluida"/>
            </div>
            <div v-else>
                <p class="w-full text-center text-gray-600">Ainda não há anotações :(</p>
            </div>
        </div>
    </div>
</template>

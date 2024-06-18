<script setup>
import { useForm } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import DangerButton from '@/Components/DangerButton.vue';
import axios from 'axios';

const anotacaoEmits = defineEmits(['updated', 'deleted'])

const componentProps = defineProps({anotacao: Object})

const formEditAnotacao = useForm({
    conteudo_anotacao: componentProps.anotacao.conteudo_anotacao
})

function showOpcoesAnotacao(id_anotacao){
    var anotacao = document.getElementById('anotacao_' + id_anotacao)
    var opcoes_anotacao = document.getElementById('opcoes_anotacao_' + id_anotacao)

    anotacao.classList.add('opacity-0')

    setTimeout(() => {
        anotacao.classList.add('hidden')
        anotacao.classList.remove('opacity-0')

        opcoes_anotacao.classList.remove('hidden')
    }, 301)
}

function closeOpcoesAnotacao(id_anotacao){
    var anotacao = document.getElementById('anotacao_' + id_anotacao)
    var opcoes_anotacao = document.getElementById('opcoes_anotacao_' + id_anotacao)

    opcoes_anotacao.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        opcoes_anotacao.classList.add('hidden')
        opcoes_anotacao.classList.remove('opacity-0', 'transition', 'duration-300')

        anotacao.classList.remove('hidden')
    }, 301)
}

function updateAnotacao(id_anotacao){
    axios.put(route('api.update.anotacao', id_anotacao), {
        conteudo_anotacao: formEditAnotacao.conteudo_anotacao
    }).then(response => {
        if(response.data.status == 'success'){
            anotacaoEmits('updated', response.data.anotacao_atualizada)
            formEditAnotacao.conteudo_anotacao = response.data.anotacao_atualizada.conteudo_anotacao
            formEditAnotacao.errors = []
            closeOpcoesAnotacao(id_anotacao)
        } else {
            formEditAnotacao.errors = response.data.errors
        }
    })
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

function deleteAnotacao(id_anotacao){
    axios.delete(route('api.delete.anotacao', id_anotacao)).then(response => {
        if(response.data.status == 'success'){
            closeOpcoesAnotacao(id_anotacao)
            setTimeout(() => {
                anotacaoEmits('deleted', response.data.anotacao_excluida)
            }, 301)
        }
    })
}

function dateFormat(date){
    let data = new Date(date)
    return data.toLocaleDateString('pt-BR')
}
</script>

<template>
    <li @click="showOpcoesAnotacao(anotacao.id)" class="w-full p-3 rounded-2xl cursor-pointer hover:bg-gray-200 transition duration-300" :id="'anotacao_' + anotacao.id">
        <div class="w-full flex items-center justify-between">
            <p class="text-sm sm:text-base">- {{ anotacao.conteudo_anotacao }}</p>
            <p class="text-gray-500 text-sm">{{ dateFormat(anotacao.created_at) }}</p>
        </div>
    </li>
    <li class="hidden space-y-4" :id="'opcoes_anotacao_' + anotacao.id">
        <div class="w-full flex justify-end">
            <button @click="closeOpcoesAnotacao(anotacao.id)"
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
        <form @submit.prevent="updateAnotacao(anotacao.id)" class="w-full space-y-4">
            <div>
                <TextInput
                    id="update_anotacao"
                    class="mt-1 block w-full"
                    type="text"
                    required
                    autofocus
                    v-model="formEditAnotacao.conteudo_anotacao"
                />

                <InputError class="mt-2" :message="errorFormat(formEditAnotacao.errors.conteudo_anotacao)" />
            </div>
            <div class="w-full flex justify-end space-x-2">
                <DangerButton @click="deleteAnotacao(anotacao.id)">
                    <p>Apagar anotação</p>
                </DangerButton>
                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formEditAnotacao.processing }" :disabled="formEditAnotacao.processing">
                    <p>Editar Anotação</p>
                </AuraRegularButton>
            </div>
        </form>
    </li>
</template>

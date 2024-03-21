<script setup>
import { useForm } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import DangerButton from '@/Components/DangerButton.vue';

const props = defineProps({
    anotacao: Object
})

const anotacaoSessaoEmits = defineEmits(['deleted'])

var loaded_anotacao = props.anotacao

const formEditAnotacaoSessao = useForm({
    conteudo_anotacao: props.anotacao.conteudo,
    processing: false,
    errors: {}
})

function showOpcoesAnotacao(){
    var anotacao = document.getElementById('anotacao_sessao_' + props.anotacao.id)
    var opcoes_anotacao = document.getElementById('opcoes_anotacao_sessao_' + props.anotacao.id)

    anotacao.classList.add('opacity-0')

    setTimeout(() => {
        anotacao.classList.add('hidden')
        anotacao.classList.remove('opacity-0')

        opcoes_anotacao.classList.remove('hidden')
    }, 301)
}

const closeOpcoesAnotacao = () => {
    var anotacao = document.getElementById('anotacao_sessao_' + props.anotacao.id)
    var opcoes_anotacao = document.getElementById('opcoes_anotacao_sessao_' + props.anotacao.id)

    opcoes_anotacao.classList.add('opacity-0')

    setTimeout(() => {
        opcoes_anotacao.classList.add('hidden')
        opcoes_anotacao.classList.remove('opacity-0')

        anotacao.classList.remove('hidden')
    }, 301)
}

const updateAnotacaoSessao = () => {
    formEditAnotacaoSessao.processing = true

    axios.put(route('api.update.anotacao.sessao', props.anotacao.id), {
        conteudo_anotacao: formEditAnotacaoSessao.conteudo_anotacao
    })
    .then(response => {
        if(response.data.status == 'success'){
            formEditAnotacaoSessao.processing = false
            loaded_anotacao = response.data.anotacao_atualizada
            closeOpcoesAnotacao()
        } else {
            formEditAnotacaoSessao.processing = false
            formEditAnotacaoSessao.errors = response.data.errors
        }
    })
    .finally(() => {
        formEditAnotacaoSessao.processing = false
    })
}

const deleteAnotacao = () => {
    var anotacao_excluida = null

    axios.delete(route('api.delete.anotacao.sessao', props.anotacao.id))
    .then(response => {
        if(response.data.status == 'success'){
            anotacao_excluida = response.data.anotacao_excluida
            closeOpcoesAnotacao()
        }
    }).finally(() => {
        setTimeout(() => {
            anotacaoSessaoEmits('deleted', anotacao_excluida)
        }, 301)
    })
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
    <div class="w-full p-3 px-4 bg-gray-100 rounded-2xl hover:bg-gray-200 transition duration-300 cursor-pointer"
    :id="'anotacao_sessao_' + anotacao.id"
    @click="showOpcoesAnotacao">
        {{ loaded_anotacao.conteudo }}
    </div>

    <div class="hidden space-y-4 transition duration-300" :id="'opcoes_anotacao_sessao_' + anotacao.id">
        <div class="w-full flex justify-end">
            <button @click="closeOpcoesAnotacao"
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
        <form @submit.prevent="updateAnotacaoSessao" class="w-full space-y-4">
            <div>
                <TextInput
                    id="update_anotacao"
                    class="mt-1 block w-full"
                    type="text"
                    required
                    autofocus
                    v-model="formEditAnotacaoSessao.conteudo_anotacao"
                />

                <InputError class="mt-2" :message="errorFormat(formEditAnotacaoSessao.errors.conteudo_anotacao)" />
            </div>
            <div class="w-full flex justify-end space-x-2">
                <DangerButton @click="deleteAnotacao(anotacao.id)">
                    <p>Apagar anotação</p>
                </DangerButton>
                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formEditAnotacaoSessao.processing }" :disabled="formEditAnotacaoSessao.processing">
                    <p>Editar Anotação</p>
                </AuraRegularButton>
            </div>
        </form>
    </div>
</template>

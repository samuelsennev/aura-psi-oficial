<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';
import { router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    id_paciente: String,
    sessao: Object
})

const detalheEmits = defineEmits(['updated'])

var loaded_sessao = props.sessao

const formEditSessao = useForm({titulo: loaded_sessao.titulo, processing: false, errors: {}})

const updateSessao = () => {
    formEditSessao.processing = true

    axios.put(route('api.update.sessao', {id_paciente: props.id_paciente, id_sessao: props.sessao.id}), {
        titulo: formEditSessao.titulo
    })
    .then(response => {
        if(response.data.status == 'success'){
            formEditSessao.processing = false
            loaded_sessao = response.data.sessao_atualizada

            detalheEmits('updated', response.data.sessao_atualizada)
        } else {
            formEditSessao.processing = false
            formEditSessao.errors = response.data.errors
        }
    })
    .finally(() => {
        formEditSessao.processing = false
    })
}

const showConfirmDelete = () => {
    var aviso_excluir_sessao = document.getElementById('aviso_excluir_sessao');
    var confirmar_excluir_sessao = document.getElementById('confirmar_excluir_sessao');

    aviso_excluir_sessao.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        aviso_excluir_sessao.classList.add('hidden')

        aviso_excluir_sessao.classList.remove('opacity-0', 'transition', 'duration-300')
        confirmar_excluir_sessao.classList.remove('hidden')
    }, 301)
}

const closeConfirmDelete = () => {
    var aviso_excluir_sessao = document.getElementById('aviso_excluir_sessao');
    var confirmar_excluir_sessao = document.getElementById('confirmar_excluir_sessao');

    confirmar_excluir_sessao.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        confirmar_excluir_sessao.classList.add('hidden')

        confirmar_excluir_sessao.classList.remove('opacity-0', 'transition', 'duration-300')
        aviso_excluir_sessao.classList.remove('hidden')
    }, 301)
}

const deleteSessao = () => {
    axios.delete(route('api.delete.sessao', {id_sessao: props.sessao.id}))
    .then(response => {
        if(response.data.status == 'error'){
            alert(response.data.message)
        }
    })
    .finally(() => {
        router.get(route('web.paciente', props.id_paciente))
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
</script>

<template>
    <div class="hidden w-full pb-1 transition duration-300 space-y-4">
        <!-- Form Edit Sessao -->
        <form @submit.prevent="updateSessao" class="w-full space-y-4">
            <div>
                <InputLabel for="sessao" value="Título"/>
                <TextInput
                    id="sessao"
                    class="mt-1 block w-full text-sm sm:text-base"
                    type="text"
                    required
                    autofocus
                    placeholder="Como gostaria de se referir à essa sessão?"
                    v-model="formEditSessao.titulo"
                />

                <InputError class="mt-2" :message="errorFormat(formEditSessao.errors.titulo)" />
            </div>
            <div class="w-full flex justify-end">
                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formEditSessao.processing }" :disabled="formEditSessao.processing">
                    <p>Atualizar Sessão</p>
                </AuraRegularButton>
            </div>
        </form>

        <div class="border-t"></div>

        <!-- Section Excluir Sessao -->
        <div class="w-full space-y-3" id="aviso_excluir_sessao">
            <p class="w-full font-bold text-black">Excluir Sessão</p>
            <p class="w-full text-gray-500">
                Antes de excluir essa sessão, gostaríamos que soubesse que as anotações adicionadas nela serão excluídas também.
                Caso queira manter as anotações, recomendamos que as salve em um local seguro.
            </p>
            <div class="flex items-center justify-end">
                <DangerButton @click="showConfirmDelete">
                    Excluir Sessão
                </DangerButton>
            </div>
        </div>
        <div class="w-full hidden space-y-3" id="confirmar_excluir_sessao">
            <p class="w-full font-bold text-black">Tem certeza?</p>
            <p class="w-full text-gray-500">
                Você tem certeza que deseja excluir essa sessão? Essa ação é irreversível.
            </p>
            <div class="flex items-center justify-end space-x-2">
                <button @click="closeConfirmDelete" class="p-2 px-4 bg-gray-200 rounded-xl hover:bg-gray-400 transition duration-300">
                    Cancelar
                </button>
                <DangerButton @click="deleteSessao">
                    Sim, excluir!
                </DangerButton>
            </div>
        </div>
    </div>
</template>

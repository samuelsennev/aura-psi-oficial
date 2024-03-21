<script setup>
import { router, useForm } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';

const props = defineProps({
    id_paciente: Number,
    sessao: Object
})

const openSessao = () => {
    router.get(route('web.pacientes.sessao', {id_paciente: props.id_paciente, id_sessao: props.sessao.id}))
}

function dateFormat(date){
    let data = new Date(date)
    return data.toLocaleDateString('pt-BR')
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
    <div @click="openSessao(sessao.id)" :id="'sessao_' + sessao.id" class="w-full bg-gray-200 rounded-xl p-3 hover:bg-gray-300 transition duration-300 cursor-pointer">
        <div class="w-full flex items-center justify-between">
            <p class="text-sm sm:text-base">{{ sessao.titulo }}</p>
            <p class="text-gray-500 text-sm">{{ dateFormat(sessao.created_at) }}</p>
        </div>
    </div>
</template>

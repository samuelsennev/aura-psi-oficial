<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';
import { useForm } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';

const props = defineProps({
    pacientes: Object,
});

const form = useForm({
    file: null,
    local_recebimento: 1,
    nome_arquivo: '',
    errors: {},
});

function submit() {
    const file = form.file;
    form.processing = true;

    var submit_button = document.getElementsByClassName('submit-button')[0];

    // Trocar o texto "enviar" por um spinner
    submit_button.innerHTML = '<svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V2.5"></path></svg> Enviando...';

    const formData = new FormData();
    formData.append('file', file);
    formData.append('local_recebimento', form.local_recebimento);
    formData.append('nome_arquivo', form.nome_arquivo);

    axios.post(route('api.upload.audio'), formData, {
        headers: {
            'Content-Type': 'multipart/form-data',
        },
    }).then(response => {
        if(response.data.status == 'success'){
            form.reset();

            // Remove the file from the input
            document.getElementById('file').value = null;
        } else {
            form.errors = response.data.errors;
        }
    }).catch(error => {
        if (error.response.status === 422) {
            form.errors = error.response.data.errors;
        }
    });

    form.processing = false;

    // Trocar o spinner por "enviar"
    submit_button.innerHTML = 'Enviar';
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
    <AppLayout title="Home">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Olá, {{ $page.props.auth.user.nome.split(' ')[0] }}!
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-2">
                <div class="w-full bg-white rounded-2xl shadow-md p-4">
                    <form @submit.prevent="submit" class="space-y-4">
                        <p class="text-lg">Fazer upload de arquivo</p>
                        <div class="space-y-2">
                            <InputLabel for="file" value="Arquivo" />
                            <input id="file" type="file" @input="form.file = $event.target.files[0]" class="w-full" required/>
                            <InputError :message="errorFormat(form.errors.file)" />
                        </div>

                        <div class="space-y-2">
                            <InputLabel for="ocasiao_pagamento" value="Local de recebimento" />
                            <!-- Onde você gostaria de receber o resumo do caso -->
                            <select v-model="form.local_recebimento"
                                class="w-full mt-1 rounded-xl bg-gray-200 border-none" required>
                                <option value="1">E-mail</option>
                                <option value="2">Whatsapp</option>
                                <!-- <option value="3">Aqui na plataforma</option> -->
                            </select>
                        </div>

                        <div class="space-y-2">
                            <InputLabel for="nome" value="Dê um nome para o arquivo (não usar caracteres especiais)" />
                            <TextInput id="nome" v-model="form.nome_arquivo" type="text" class="mt-1 block w-full"
                                placeholder="Ex.: Sessão fulano 26/07" required />
                            <InputError class="mt-2" :message="errorFormat(form.errors.nome)" />
                        </div>

                        <div class="mt-4 flex items-center justify-end">
                            <AuraRegularButton type="submit" class="submit-button" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Enviar
                            </AuraRegularButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';
import { useForm } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import {useToast} from 'vue-toast-notification';
import 'vue-toast-notification/dist/theme-sugar.css';

const toast = useToast();

const props = defineProps({
    pacientes: Object,
});

const form = useForm({
    file: null,
    local_recebimento: 1,
    nome_arquivo: '',
});

function submit() {
    form.post(route('audios.store'), {
        onSuccess: () => {

            form.reset();
            toast.open({
                message: 'Tudo certo! o audio foi enviado com sucesso!',
                type: 'success',
                position: 'top-right',
                duration: 4000
            });
        },
        onError: () => {

            toast.open({
                message: 'Oops! houve um erro ao enviar, tente novamente por favor.',
                type: 'error',
                position: 'top-right',
                duration: 4000
            });
        }
    })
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
            <div class="max-w-2xl mx-auto  lg:px-8 space-y-2">
                <div class="w-full bg-white rounded-2xl shadow-md p-4">
                    <form @submit.prevent="submit" class="space-y-4">
                        <p class="text-lg">Fazer upload de arquivo</p>
                        <div v-if="form.progress" class="progress-bar space-y-1">
                            <div class="w-full rounded-full h-2 bg-gray-200">
                                <div class="bg-green-500 h-2 rounded-full" :style="{ width: form.progress.percentage + '%' }"></div>
                            </div>
                            <p class="w-full text-right text-sm text-gray-400">{{ form.progress.percentage + '%' }}</p>
                        </div>
                        <div class="space-y-2">
                            <InputLabel for="file" value="Arquivo" />
                            <input id="file" :disabled="form.processing" type="file"
                                @input="form.file = $event.target.files[0]" class="w-full" />

                            <InputError v-show="form.errors.file" class="mt-2" :message="form.errors.file" />
                        </div>

                        <div class="space-y-2">
                            <InputLabel for="ocasiao_pagamento" value="Local de recebimento" />
                            <!-- Onde você gostaria de receber o resumo do caso -->
                            <select v-model="form.local_recebimento" :disabled="form.processing"
                                class="w-full mt-1 rounded-xl bg-gray-200 border-none" required>
                                <option value="1">E-mail</option>
                                <option value="2">Whatsapp</option>
                                <!-- <option value="3">Aqui na plataforma</option> -->
                            </select>
                        </div>

                        <div class="space-y-2">
                            <InputLabel for="nome" value="Dê um nome para o arquivo (não usar caracteres especiais)" />
                            <TextInput id="nome" :disabled="form.processing" v-model="form.nome_arquivo" type="text"
                                class="mt-1 block w-full" placeholder="Ex.: Sessão fulano 26/07" />

                            <InputError v-show="form.errors.nome_arquivo" class="mt-2" :message="form.errors.nome_arquivo" />
                        </div>

                        <div class="mt-4 flex items-center justify-end">
                            <AuraRegularButton type="submit" class="submit-button"
                                :class="{ 'opacity-50': form.processing }" :disabled="form.processing">
                                <div v-if="form.processing" class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 mr-2"
                                        viewBox="0 0 24 24">
                                        <path fill="white"
                                            d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z">
                                            <animateTransform attributeName="transform" dur="0.75s"
                                                repeatCount="indefinite" type="rotate" values="0 12 12;360 12 12" />
                                        </path>
                                    </svg>
                                    Enviando, aguarde...
                                </div>
                                <span v-else>Enviar</span>
                            </AuraRegularButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

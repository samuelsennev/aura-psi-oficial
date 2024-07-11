<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';
import { ref } from 'vue';

const props = defineProps({
    psicologos: Object
})

var psicologos = props.psicologos

// Form procurar psi
const formProcurarPsi = useForm({
    input: '',
    processing: false,
});

var resultados_pesquisa = null
// Pesquisar por um psi cadastrado
function searchPsi(){
    formProcurarPsi.processing = true

    axios.post(route('api.search.psi'), {
        input: formProcurarPsi.input,
    }).then(response => {
        if(response.data.status == 'success'){
            resultados_pesquisa = response.data.user
        } else {
            formProcurarPsi.errors = response.data.errors
        }
    }).finally(() => {
        formProcurarPsi.processing = false;
    });
}

const showModalPsi = ref(false)
const dadosPsi = ref(null)
const openModalPsi = (psiId) => {
    if(psiId){
        dadosPsi.value = psicologos.find(p => p.id == psiId)
    } else {
        dadosPsi.value = resultados_pesquisa
    }

    showModalPsi.value = true
}

function getPaciente(pacientes, id) {
    return pacientes.find(p => p.id == id).nome
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

function deletePsi(psiId) {
    axios.delete(route('api.delete.user', {'user_id': psiId})).then(response => {
        if(response.data.status == 'success'){
            // Atualizar lista de psicologos
            psicologos = psicologos.filter(p => p.id != psiId)
            showModalPsi.value = false
        }
    })
}

const suspenderPsi = (psiId) => {
    axios.put(route('api.suspender.user', {'user_id': psiId})).then(response => {
        if(response.data.status == 'success'){
            showModalPsi.value = false
        }
    })
}
</script>

<template>
    <AppLayout title="Admin - Psicólogos">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Psicólogos
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-4">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-3">
                <!-- Modal - Info Psi -->
                <Modal :show="showModalPsi" @close="showModalPsi = false">
                    <div class="w-full p-4 bg-white rounded-2xl space-y-1">
                        <p class="w-full font-bold">{{ dadosPsi.nome }}</p>
                        <p class="w-full text-gray-500">Email: {{ dadosPsi.email }}</p>

                        <!-- Botão excluir psicologo -->
                        <div class="w-full flex items-center justify-end">
                            <div class="flex items-center justify-between space-x-2">
                                <button type="button" class="rounded-2xl p-2 px-4 hover:bg-gray-200 transition duration-300" @click="showModalPsi = false">
                                    <p>Fechar</p>
                                </button>

                                <AuraRegularButton type="button" @click="suspenderPsi(dadosPsi.id)" class="ms-4">
                                    <p>Suspender</p>
                                </AuraRegularButton>

                                <DangerButton @click="deletePsi(dadosPsi.id)">
                                    <p>Excluir Psicologo</p>
                                </DangerButton>
                            </div>
                        </div>
                    </div>
                </Modal>

                <!-- Form para pesquisa de usuário -->
                <p class="w-full font-bold text-xl">Procurar psi:</p>
                <form @submit.prevent="searchPsi" class="space-x-2">
                    <div class="w-full flex justify-center space-x-2">
                        <TextInput
                            id="input"
                            v-model="formProcurarPsi.input"
                            type="text"
                            class="block w-full bg-white rounded-xl shadow-md p-2 border-none"
                            placeholder="Nome do psi"
                            required
                        />
                        <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formProcurarPsi.processing }" :disabled="formProcurarPsi.processing">
                            <p>Pesquisar</p>
                        </AuraRegularButton>
                    </div>
                    <InputError class="mt-2" :message="errorFormat(formProcurarPsi.errors.input)" />
                </form>

                <!-- Resultados pesquisa -->
                <div v-if="resultados_pesquisa != null"
                class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-1
                hover:bg-gray-200 hover:shadow-none hover:cursor-pointer transition duration-300"
                @click="openModalPsi()">
                    <p class="font-semibold text-lg">{{ resultados_pesquisa.nome }}</p>
                    <p class="text-gray-500">Pacientes: {{ resultados_pesquisa.pacientes.length }}</p>
                </div>

                <div v-for="psi in psicologos" :key="psi" class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-1 hover:bg-gray-200 hover:shadow-none hover:cursor-pointer transition duration-300"
                @click="openModalPsi(psi.id)">
                    <p class="font-semibold text-lg">{{ psi.nome }}</p>
                    <p class="text-gray-500">Pacientes: {{ psi.pacientes.length }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

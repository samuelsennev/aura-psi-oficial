<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';
import { ref } from 'vue';

const props = defineProps({
    quantidade_contas: Number,
    contas_com_mais_de_um_acesso: Number,
    contas_acessadas_diariamente: Number,
    todos_usuarios: Object,
})

const formAddAdmin = useForm({
    email: '',
    processing: false,
});

function showAddForm(form_sufix){
    var form = document.getElementById('form_adicionar_' + form_sufix)
    var botao_abrir_form = document.getElementById('botao_abrir_' + form_sufix)
    var botao_fechar_form = document.getElementById('botao_fechar_' + form_sufix)

    botao_abrir_form.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        form.classList.remove('hidden')
        form.classList.replace('opacity-0', 'opacity-100')

        botao_abrir_form.classList.add('hidden')
        botao_abrir_form.classList.remove('opacity-0', 'transition', 'duration-300')

        botao_fechar_form.classList.remove('hidden')
    }, 301)
}

function closeAddForm(form_sufix){
    var form = document.getElementById('form_adicionar_' + form_sufix)
    var botao_abrir_form = document.getElementById('botao_abrir_' + form_sufix)
    var botao_fechar_form = document.getElementById('botao_fechar_' + form_sufix)

    botao_fechar_form.classList.add('opacity-0', 'transition', 'duration-300')
    form.classList.replace('opacity-100', 'opacity-0')

    setTimeout(() => {
        form.classList.add('hidden')

        botao_fechar_form.classList.add('hidden')
        botao_fechar_form.classList.remove('opacity-0', 'transition', 'duration-300')

        botao_abrir_form.classList.remove('hidden')
    }, 301)
}

const submitFormAdmin = () => {
    formAddAdmin.processing = true

    axios.post(route('api.add.admin'), {
        email: formAddAdmin.email,
    }).then(response => {
        if(response.data.status == 'success'){
            formAddAdmin.reset()
            closeAddForm('admin')
        } else {
            formAddAdmin.errors = response.data.errors
        }
    }).finally(() => {
        formAddAdmin.processing = false;
    });
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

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
const openModalPsi = () => {
    showModalPsi.value = true
}

function getPaciente(pacientes, id) {
    return pacientes.find(p => p.id == id).nome
}
</script>

<template>
    <AppLayout title="Admin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-4">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-3">
                <Modal :show="showModalPsi" @close="showModalPsi = false">
                    <div class="w-full p-4 bg-white rounded-2xl space-y-1">
                        <p class="w-full font-bold">{{ resultados_pesquisa.nome }}</p>
                        <p class="w-full text-gray-500">Email: {{ resultados_pesquisa.email }}</p>
                        <p class="w-full text-gray-500">Pacientes: {{ resultados_pesquisa.pacientes.length }}</p>
                        <p class="w-full text-gray-500">Pacientes em automação: {{ resultados_pesquisa.pacientes_automatizados.length }}</p>
                        <hr>
                        <p class="w-full font-bold">Pacientes:</p>
                        <div v-for="paciente in resultados_pesquisa.pacientes" :key="paciente" class="w-full p-1">
                            <p>- {{ paciente.nome }}</p>
                        </div>

                        <p class="w-full font-bold">Pacientes em automação:</p>
                        <div v-for="paciente_auto in resultados_pesquisa.pacientes_automatizados" :key="paciente_auto.paciente_id" class="w-full p-1">
                            <p>- {{ getPaciente(resultados_pesquisa.pacientes, paciente_auto.paciente_id) }}</p>
                        </div>
                    </div>
                </Modal>
                <!-- Add new admin -->
                <div class="flex justify-end space-x-2">
                    <AuraRegularButton @click="showAddForm('admin')" id="botao_abrir_admin">
                        <p>Adicionar Admin</p>
                    </AuraRegularButton>

                    <button @click="closeAddForm('admin')"
                        class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                        id="botao_fechar_admin">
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

                <!-- Form - Adicionar Entrada -->
                <div class="w-full bg-white rounded-2xl p-4 shadow-md hidden opacity-0 transition duration-300" id="form_adicionar_admin">
                    <form @submit.prevent="submitFormAdmin" class="space-y-4">
                        <!-- Titulo da entrada -->
                        <div>
                            <InputLabel for="email" value="E-mail do novo administrador" />
                            <TextInput
                                id="email"
                                v-model="formAddAdmin.email"
                                type="email"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError class="mt-2" :message="errorFormat(formAddAdmin.errors.email)" />
                        </div>

                        <div class="w-full flex justify-end">
                            <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAddAdmin.processing }" :disabled="formAddAdmin.processing">
                                <p>Adicionar Admin</p>
                            </AuraRegularButton>
                        </div>
                    </form>
                </div>

                <div class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-4">
                    <p class="w-full font-bold text-xl">Contas criadas:</p>
                    <p class="w-full text-center text-4xl">{{ quantidade_contas }}</p>
                </div>

                <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-4">
                        <p class="w-full text-lg">Contas acessadas mais de uma vez:</p>
                        <p class="w-full text-center text-4xl">{{ contas_com_mais_de_um_acesso }}</p>
                    </div>

                    <div class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-4">
                        <p class="w-full text-lg">Contas diariamente ativas:</p>
                        <p class="w-full text-center text-4xl">{{ contas_acessadas_diariamente }}</p>
                    </div>
                </div>
                <hr>
                <!-- Form para pesquisa de usuário -->
                <p class="w-full font-bold text-xl">Procuar psi:</p>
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
                <div v-if="resultados_pesquisa" class="w-full bg-white overflow-hidden shadow-md rounded-2xl p-3 space-y-1 hover:bg-gray-200 hover:shadow-none hover:cursor-pointer transition duration-300"
                @click="openModalPsi()">
                    <p class="font-semibold text-lg">{{ resultados_pesquisa.nome }}</p>
                    <p class="text-gray-500">Pacientes: {{ resultados_pesquisa.pacientes.length }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

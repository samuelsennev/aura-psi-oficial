<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';

const props = defineProps({
    pacientes: Object
})

var loadedPacientes = ref(Object.values(props.pacientes))

const form = useForm({
    nome: '',
    data_nascimento: '',
    cpf: '',
    estado_civil: '',
    cidade: '',
    estado: '',
    celular: '',
    profissao: '',
    nivel_escolaridade: '',
});

function showForm(){
    let child_cards = document.getElementById('cards').children
    var index_of_current_showing_card = null
    var current_showing_card = null

    var index_of_hidden_card = null
    var hidden_card = null

    for (var i = 0; i < child_cards.length; i++){
        if(!child_cards[i].classList.contains('hidden')){
            index_of_current_showing_card = i
        } else {
            index_of_hidden_card = i
        }
    }

    current_showing_card = child_cards[index_of_current_showing_card]
    hidden_card = child_cards[index_of_hidden_card]

    current_showing_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

    setTimeout(() => {
        current_showing_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
        current_showing_card.classList.add('hidden')

        hidden_card.classList.remove('hidden')
    }, 300);
}

function closeForm(){
    let child_cards = document.getElementById('cards').children
    var index_of_current_showing_card = null
    var current_showing_card = null

    var index_of_hidden_card = null
    var hidden_card = null

    for (var i = 0; i < child_cards.length; i++){
        if(!child_cards[i].classList.contains('hidden')){
            index_of_current_showing_card = i
        } else {
            index_of_hidden_card = i
        }
    }

    current_showing_card = child_cards[index_of_current_showing_card]
    hidden_card = child_cards[index_of_hidden_card]

    current_showing_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

    setTimeout(() => {
        current_showing_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
        current_showing_card.classList.add('hidden')

        hidden_card.classList.remove('hidden')
    }, 300);
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

const submit = () => {
    axios.post(route('api.add.paciente'), {
        nome: form.nome,
        data_nascimento: form.data_nascimento,
        cpf: form.cpf,
        estado_civil: form.estado_civil,
        cidade: form.cidade,
        estado: form.estado,
        celular: form.celular,
        profissao: form.profissao,
        nivel_escolaridade: form.nivel_escolaridade,
    }).then(response => {
        if(response.data.status == 'success'){
            // loadedPacientes.value.push(response.data.novo_paciente)
            loadedPacientes.value[loadedPacientes.value.length] = response.data.novo_paciente
            form.errors = []
            form.reset()
            closeForm()
        } else {
            form.errors = response.data.errors
        }
    })
};
</script>

<template>
    <AppLayout title="Pacientes">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Seus Pacientes
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" id="cards">

                <div class="space-y-4" id="card_listagem_pacientes">
                    <div class="flex justify-end mx-3">
                        <AuraRegularButton @click="showForm()">
                            <p>Adicionar Paciente</p>
                        </AuraRegularButton>
                    </div>
                    <div v-if="pacientes.length > 0" class="grid sm:grid-cols-3 grid-cols-1 gap-3 mx-3">
                        <a v-for="paciente in loadedPacientes" :key="paciente" :href="route('web.paciente', paciente.id)"
                        class="bg-white shadow-md rounded-2xl sm:mx-0 p-2 hover:bg-gray-200 hover:shadow-none transition duration-300">
                            <div class="w-full flex flex-row justify-start items-center space-x-4">
                                <img src="../../../../../public/icons/default_no_gender.jpg" alt="pacientes"
                                class="h-12 w-12 rounded-xl inline-block object-cover flex-shrink-0">
                                <p>{{ paciente.nome }}</p>
                            </div>
                        </a>
                    </div>
                    <div v-else class="mx-3">
                        <p class="w-full mt-8 text-center">Você ainda não possui pacientes adicionados :(</p>
                    </div>
                </div>

                <div class="hidden max-w-2xl mx-auto space-y-3" id="card_adicionar_paciente">
                    <button @click="closeForm()" class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 mx-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    <div class="bg-white rounded-2xl shadow-md p-4 mx-3 space-y-4">
                        <form @submit.prevent="submit">
                            <!-- Nome -->
                            <div>
                                <InputLabel for="nome" value="Nome do Paciente" />
                                <TextInput
                                    id="nome"
                                    v-model="form.nome"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    autofocus
                                    autocomplete="name"
                                />
                                <InputError class="mt-2" :message="errorFormat(form.errors.nome)" />
                            </div>

                            <!-- Data de nascimento -->
                            <div class="mt-4">
                                <InputLabel for="data_nascimento" value="Data de nascimento" />
                                <TextInput
                                    id="data_nascimento"
                                    v-model="form.data_nascimento"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-mask-date.br
                                    required
                                />
                                <InputError class="mt-2" :message="errorFormat(form.errors.data_nascimento)" />
                            </div>

                            <!-- CPF -->
                            <div class="mt-4">
                                <InputLabel for="cpf" value="CPF" />
                                <TextInput
                                    id="cpf"
                                    v-model="form.cpf"
                                    v-mask-cpf
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    autofocus
                                    autocomplete="cpf"
                                />
                                <InputError class="mt-2" :message="errorFormat(form.errors.cpf)" />
                            </div>

                            <!-- Estado Civil -->
                            <div class="mt-4">
                                <InputLabel for="estado_civil" value="Estado Civil" />
                                <TextInput
                                    id="estado_civil"
                                    v-model="form.estado_civil"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    autofocus
                                    autocomplete="estado_civil"
                                />
                                <InputError class="mt-2" :message="errorFormat(form.errors.estado_civil)" />
                            </div>

                            <div class="mt-4 w-full grid grid-cols-2 items-center gap-4">
                                <!-- Cidade -->
                                <div class="w-full">
                                    <InputLabel for="cidade" value="Cidade" />
                                    <TextInput
                                        id="cidade"
                                        v-model="form.cidade"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                        autocomplete="cidade"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(form.errors.cidade)" />
                                </div>

                                <!-- Estado -->
                                <div class="w-full">
                                    <InputLabel for="estado" value="Estado" />
                                    <TextInput
                                        id="estado"
                                        v-model="form.estado"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                        autocomplete="estado"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(form.errors.estado)" />
                                </div>
                            </div>

                            <!-- Celular -->
                            <div class="mt-4">
                                <InputLabel for="celular" value="Telefone/Celular" />
                                <TextInput
                                    id="celular"
                                    v-model="form.celular"
                                    v-mask-phone.br
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    autofocus
                                    autocomplete="celular"
                                />
                                <InputError class="mt-2" :message="errorFormat(form.errors.celular)" />
                            </div>

                            <div class="mt-4 w-full grid grid-cols-1 sm:grid-cols-2 items-center gap-4">
                                <!-- Profissão -->
                                <div class="w-full">
                                    <InputLabel for="profissao" value="Profissão" />
                                    <TextInput
                                        id="profissao"
                                        v-model="form.profissao"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                        autocomplete="profissao"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(form.errors.profissao)" />
                                </div>

                                <!-- Nível escolaridade -->
                                <div class="w-full">
                                    <InputLabel for="nivel_escolaridade" value="Nível de escolaridade" />
                                    <TextInput
                                        id="nivel_escolaridade"
                                        v-model="form.nivel_escolaridade"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                        autocomplete="nivel_escolaridade"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(form.errors.nivel_escolaridade)" />
                                </div>
                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Adicionar
                                </AuraRegularButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Anotacao from '@/Components/Anotacao.vue';

const pageProps = defineProps({paciente: Object});
const paciente = pageProps.paciente
const prontuarios = [
    {titulo: 'Prontuário 1', data: '12/02/2024'},
    {titulo: 'Prontuário 2', data: '19/03/2024'},
    {titulo: 'Prontuário 3', data: '26/03/2024'},
    {titulo: 'Prontuário 4', data: '03/03/2024'},
    {titulo: 'Prontuário 5', data: '12/02/2024'},
    {titulo: 'Prontuário 6', data: '19/03/2024'},
    {titulo: 'Prontuário 7', data: '26/03/2024'},
    {titulo: 'Prontuário 8', data: '03/03/2024'},
    {titulo: 'Prontuário 1', data: '12/02/2024'},
    {titulo: 'Prontuário 2', data: '19/03/2024'},
    {titulo: 'Prontuário 3', data: '26/03/2024'},
    {titulo: 'Prontuário 4', data: '03/03/2024'},
    {titulo: 'Prontuário 5', data: '12/02/2024'},
    {titulo: 'Prontuário 6', data: '19/03/2024'},
    {titulo: 'Prontuário 7', data: '26/03/2024'},
    {titulo: 'Prontuário 8', data: '03/03/2024'},
]
var anotacoes = paciente.anotacoes

// General Functions
function showCard(card_name){
    const cards = document.getElementById('cards').children
    const buttons = document.getElementById('info_buttons').children

    for (let index = 0; index < cards.length; index++) {
        const card = cards[index];
        const button = buttons[index];
        var current_showing = null

        if(!card.classList.contains('hidden')){
            current_showing = card

            card.classList.add('opacity-0')

            setTimeout(() => {
                card.classList.remove('opacity-0')
                card.classList.add('hidden')
            }, 300)

            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200')
        } else if(card.id == 'card_'+card_name){
            setTimeout(() => {
                card.classList.remove('hidden')
            }, 300)

            button.classList.replace('text-gray-500', 'text-white')
            button.classList.add('bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-gray-200', 'hover:bg-indigo-500')
        } else {
            card.classList.add('hidden')
            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('text-white', 'bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200')
        }
    }
}

function showForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let area_informacoes_adicionadas = document.getElementById(form_sufix + '_adicionadas')
    let botao_abrir = document.getElementById('botao_abrir_' + form_sufix)
    let botao_fechar = document.getElementById('botao_fechar_' + form_sufix)

    botao_abrir.classList.add('opacity-0')
    area_informacoes_adicionadas.classList.add('opacity-0', 'transition', 'duration-300')

    setTimeout(() => {
        area_informacoes_adicionadas.classList.add('hidden')
        area_informacoes_adicionadas.classList.remove('opacity-0', 'transition', 'duration-300')

        botao_abrir.classList.add('hidden')
        botao_abrir.classList.remove('opacity-0')

        botao_fechar.classList.remove('hidden')
        form.classList.remove('hidden')
    }, 301)
}

function closeForm(form_sufix){
    let form = document.getElementById('form_' + form_sufix)
    let area_informacoes_adicionadas = document.getElementById(form_sufix + '_adicionadas')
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
        area_informacoes_adicionadas.classList.remove('hidden')
    }, 301)
}

// Forms
const formAnotacao = useForm({conteudo_anotacao: ''})
const formUpdatePaciente = useForm({
    nome: paciente.nome,
    data_nascimento: paciente.data_nascimento,
    cpf: paciente.cpf,
    estado_civil: paciente.estado_civil,
    cidade: paciente.cidade,
    estado: paciente.estado,
    celular: paciente.celular,
    profissao: paciente.profissao,
    nivel_escolaridade: paciente.nivel_escolaridade,
})
const formDeletePaciente = useForm({
    motivo_exclusao: '',
})

// Forms Submition Actions
const submitAnotacoes = () => {
    axios.post(route('api.add.anotacao', paciente.id), {
        conteudo_anotacao: formAnotacao.conteudo_anotacao
    }).then(response => {
        if(response.data.status == 'success'){
            anotacoes.push(response.data.anotacao_adicionada)
            closeForm('anotacoes')
            formAnotacao.errors = []
            formAnotacao.reset()
        } else {
            formAnotacao.errors = repsonse.data.errors
        }
    })
}

function anotacaoUpdatedHandler(anotacao_atualizada){
    for(var i = 0; i < anotacoes.length; i++){
        if(anotacoes[i].id == anotacao_atualizada.id){
            anotacoes[i].conteudo_anotacao = anotacao_atualizada.conteudo_anotacao
        }
    }
}

const updatePaciente = () => {
    formUpdatePaciente.processing = true

    axios.put(route('api.update.paciente', paciente.id), {
        nome: formUpdatePaciente.nome,
        data_nascimento: formUpdatePaciente.data_nascimento,
        cpf: formUpdatePaciente.cpf,
        estado_civil: formUpdatePaciente.estado_civil,
        cidade: formUpdatePaciente.cidade,
        estado: formUpdatePaciente.estado,
        celular: formUpdatePaciente.celular,
        profissao: formUpdatePaciente.profissao,
        nivel_escolaridade: formUpdatePaciente.nivel_escolaridade,
    }).then(response => {
        if(response.data.status == 'success'){
            formUpdatePaciente.errors = []
            formUpdatePaciente.nome = response.data.paciente_atualizado.nome
            formUpdatePaciente.data_nascimento = response.data.paciente_atualizado.data_nascimento
            formUpdatePaciente.cpf = response.data.paciente_atualizado.cpf
            formUpdatePaciente.estado_civil = response.data.paciente_atualizado.estado_civil
            formUpdatePaciente.cidade = response.data.paciente_atualizado.cidade
            formUpdatePaciente.estado = response.data.paciente_atualizado.estado
            formUpdatePaciente.celular = response.data.paciente_atualizado.celular
            formUpdatePaciente.profissao = response.data.paciente_atualizado.profissao
            formUpdatePaciente.nivel_escolaridade = response.data.paciente_atualizado.nivel_escolaridade

            formUpdatePaciente.processing = false
        } else {
            formUpdatePaciente.errors = response.data.errors
        }
    })
}

const showDeleteForm = () => {
    var sessao_excluir = document.getElementById('sessao_excluir_paciente');
    var form_excluir = document.getElementById('card_deletar_paciente');

    sessao_excluir.classList.add('transition', 'duration-300', 'opacity-0')

    setTimeout(() => {
        sessao_excluir.classList.add('hidden')

        sessao_excluir.classList.remove('transition', 'duration-300', 'opacity-0')
        form_excluir.classList.remove('hidden')
    }, 301)
}

const closeDeleteForm = () => {
    var sessao_excluir = document.getElementById('sessao_excluir_paciente');
    var form_excluir = document.getElementById('card_deletar_paciente');

    form_excluir.classList.add('transition', 'duration-300', 'opacity-0')

    setTimeout(() => {
        form_excluir.classList.add('hidden')

        form_excluir.classList.remove('transition', 'duration-300', 'opacity-0')
        sessao_excluir.classList.remove('hidden')
    }, 301)
}

const deletePaciente = () => {
    axios.post(route('api.delete.paciente', paciente.id), {
        motivo_exclusao: formDeletePaciente.motivo_exclusao
    }).then(response => {
        if(response.data.status == 'success'){
            router.get(route('web.pacientes'))
        }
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

onBeforeUnmount(() => {
    showCard('detalhes')
})
</script>

<template>
    <AppLayout title="Paciente">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ paciente.nome }}
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="p-3 space-y-4">
                    <div class="flex justify-between">
                        <Link :href="route('web.pacientes')"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </Link>
                    </div>

                    <div class="w-full p-4 bg-white rounded-2xl shadow-md space-y-6 transition duration-300">
                        <div class="w-full flex inline-block items-center justify-start space-x-4">
                            <img src="../../../../../public/storage/default_no_gender.jpg"
                                alt="users"
                                class="h-20 w-20 rounded-lg inline-block object-cover flex-shrink-0">
                            <div class="w-full">
                                <p class="w-full font-bold text-lg text-black">{{ paciente.nome }}</p>
                            </div>
                        </div>

                        <!-- Botôes dos cards -->
                        <div class="w-full grid grid-cols-3 gap-2 pt-2" id="info_buttons">
                            <button id="button_informacoes" @click="showCard('detalhes')"
                                class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                                <p class="w-full text-sm sm:text-md">Detalhes</p>
                            </button>
                            <button id="button_prontuarios" @click="showCard('prontuarios')"
                                class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                                <p class="w-full text-sm sm:text-md">Prontuários</p>
                            </button>
                            <button id="button_anotacoes" @click="showCard('anotacoes')"
                                class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                                <p class="w-full text-sm sm:text-md">Anotações</p>
                            </button>
                        </div>

                        <div class="w-full flex flex-col" id="cards">
                            <!-- Card Detalhes -->
                            <div class="w-full space-y-3 transition duration-300 p-1" id="card_detalhes">
                                <!-- Form Update Paciente -->
                                <form @submit.prevent="updatePaciente" class="space-y-4">
                                    <!-- Nome -->
                                    <div>
                                        <InputLabel for="nome" value="Nome do Paciente" />
                                        <TextInput
                                            id="nome"
                                            v-model="formUpdatePaciente.nome"
                                            type="text"
                                            class="mt-1 block w-full"
                                            required
                                            autocomplete="name"
                                        />
                                        <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.nome)" />
                                    </div>

                                    <!-- Data de nascimento -->
                                    <div class="mt-4">
                                        <InputLabel for="data_nascimento" value="Data de nascimento" />
                                        <TextInput
                                            id="data_nascimento"
                                            v-model="formUpdatePaciente.data_nascimento"
                                            type="text"
                                            class="mt-1 block w-full"
                                            v-mask-date.br
                                            required
                                        />
                                        <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.data_nascimento)" />
                                    </div>

                                    <!-- CPF -->
                                    <div class="mt-4">
                                        <InputLabel for="cpf" value="CPF" />
                                        <TextInput
                                            id="cpf"
                                            v-model="formUpdatePaciente.cpf"
                                            v-mask-cpf
                                            type="text"
                                            class="mt-1 block w-full"
                                            required
                                            autocomplete="cpf"
                                        />
                                        <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.cpf)" />
                                    </div>

                                    <!-- Estado Civil -->
                                    <div class="mt-4">
                                        <InputLabel for="estado_civil" value="Estado Civil" />
                                        <TextInput
                                            id="estado_civil"
                                            v-model="formUpdatePaciente.estado_civil"
                                            type="text"
                                            class="mt-1 block w-full"
                                            required
                                            autocomplete="estado_civil"
                                        />
                                        <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.estado_civil)" />
                                    </div>

                                    <div class="mt-4 w-full grid grid-cols-2 items-center gap-4">
                                        <!-- Cidade -->
                                        <div class="w-full">
                                            <InputLabel for="cidade" value="Cidade" />
                                            <TextInput
                                                id="cidade"
                                                v-model="formUpdatePaciente.cidade"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autocomplete="cidade"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.cidade)" />
                                        </div>

                                        <!-- Estado -->
                                        <div class="w-full">
                                            <InputLabel for="estado" value="Estado" />
                                            <TextInput
                                                id="estado"
                                                v-model="formUpdatePaciente.estado"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autocomplete="estado"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.estado)" />
                                        </div>
                                    </div>

                                    <!-- Celular -->
                                    <div class="mt-4">
                                        <InputLabel for="celular" value="Telefone/Celular" />
                                        <TextInput
                                            id="celular"
                                            v-model="formUpdatePaciente.celular"
                                            v-mask-phone.br
                                            type="text"
                                            class="mt-1 block w-full"
                                            required
                                            autocomplete="celular"
                                        />
                                        <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.celular)" />
                                    </div>

                                    <div class="mt-4 w-full grid grid-cols-1 sm:grid-cols-2 items-center gap-4">
                                        <!-- Profissão -->
                                        <div class="w-full">
                                            <InputLabel for="profissao" value="Profissão" />
                                            <TextInput
                                                id="profissao"
                                                v-model="formUpdatePaciente.profissao"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autocomplete="profissao"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.profissao)" />
                                        </div>

                                        <!-- Nível escolaridade -->
                                        <div class="w-full">
                                            <InputLabel for="nivel_escolaridade" value="Nível de escolaridade" />
                                            <TextInput
                                                id="nivel_escolaridade"
                                                v-model="formUpdatePaciente.nivel_escolaridade"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autocomplete="nivel_escolaridade"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formUpdatePaciente.errors.nivel_escolaridade)" />
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-end mt-4">
                                        <AuraRegularButton :type="'submit'" class="ms-4" :class="{ 'opacity-25': formUpdatePaciente.processing }" :disabled="formUpdatePaciente.processing">
                                            Atualizar
                                        </AuraRegularButton>
                                    </div>
                                </form>
                                <hr>

                                <!-- Section Excluir Paciente -->
                                <div class="w-full space-y-4" id="sessao_excluir_paciente">
                                    <p class="w-full font-bold text-black">Excluir paciente</p>
                                    <p class="w-full text-gray-500">
                                        Antes de excluir {{ paciente.nome.split(' ')[0] }},
                                        gostaríamos que soubesse que todas as outras informações vinculadas à essa pessoa também serão excluídas.
                                        Portanto, certifique-se de que este(a) paciente está elegível para a remoção ou não.
                                    </p>
                                    <div class="flex items-center justify-end">
                                        <DangerButton @click="showDeleteForm">
                                            Excluir paciente
                                        </DangerButton>
                                    </div>
                                </div>
                                <div class="hidden w-full" id="card_deletar_paciente">
                                    <div class="w-full flex justify-end">
                                        <button @click="closeDeleteForm"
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
                                    <form @submit.prevent="deletePaciente" class="space-y-4">
                                        <div>
                                            <InputLabel for="motivo_exclusao" value="Qual o motivo da exclusão?" />
                                            <TextInput
                                                id="motivo_exclusao"
                                                v-model="formDeletePaciente.motivo_exclusao"
                                                type="text"
                                                class="mt-1 block w-full"
                                                required
                                                autocomplete="name"
                                            />
                                            <InputError class="mt-2" :message="errorFormat(formDeletePaciente.errors.motivo_exclusao)" />
                                        </div>
                                        <div class="flex items-center justify-end">
                                            <DangerButton :type="'submit'">
                                                Excluir paciente
                                            </DangerButton>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Prontuários -->
                            <div class="space-y-4 hidden transition duration-300" id="card_prontuarios">
                                <div class="w-full space-y-4">
                                    <div class="w-full flex justify-end">
                                        <AuraRegularButton>
                                            <p>Novo Prontuário</p>
                                        </AuraRegularButton>
                                    </div>
                                    <div v-for="prontuario in prontuarios" :key="prontuario" class="w-full bg-gray-200 rounded-xl p-3">
                                        <div class="w-full flex items-center justify-between">
                                            <p class="text-sm">{{ prontuario.titulo }}</p>
                                            <p class="text-gray-500 text-sm">{{ prontuario.data }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Anotações -->
                            <div class="space-y-4 hidden transition duration-300" id="card_anotacoes">
                                <div class="w-full flex justify-end">
                                    <AuraRegularButton @click="showForm('anotacoes')" id="botao_abrir_anotacoes">
                                        <p>Nova Anotação</p>
                                    </AuraRegularButton>

                                    <button @click="closeForm('anotacoes')"
                                        class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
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

                                <!-- Form Anotações -->
                                <div class="w-full hidden" id="form_anotacoes">
                                    <form @submit.prevent="submitAnotacoes" class="w-full space-y-4">
                                        <div>
                                            <InputLabel for="anotacao" value="Nova anotação"/>
                                            <TextInput
                                                id="anotacao"
                                                class="mt-1 block w-full"
                                                type="text"
                                                required
                                                autofocus
                                                v-model="formAnotacao.conteudo_anotacao"
                                            />

                                            <InputError class="mt-2" :message="errorFormat(formAnotacao.errors.conteudo_anotacao)" />
                                        </div>
                                        <div class="w-full flex justify-end">
                                            <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAnotacao.processing }" :disabled="formAnotacao.processing">
                                                <p>Salvar Anotação</p>
                                            </AuraRegularButton>
                                        </div>
                                    </form>
                                </div>

                                <!-- Stored Anotações -->
                                <div class="w-full space-y-2" id="anotacoes_adicionadas">
                                    <p class="font-bold text-black">Suas Anotações</p>

                                    <ul v-if="anotacoes.length > 0" class="w-full space-y-1">
                                        <Anotacao @updated="anotacaoUpdatedHandler" v-for="nota in anotacoes" :key="nota" :anotacao="nota"/>
                                    </ul>
                                    <div v-else>
                                        <p class="w-full text-center text-gray-600">Você ainda não tem nenhuma anotação para {{ paciente.nome.split(' ')[0] }} :(</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

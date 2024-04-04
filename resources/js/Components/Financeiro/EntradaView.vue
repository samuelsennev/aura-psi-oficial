<script setup>
import { onUpdated, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios'
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import CardEntrada from '@/Components/Financeiro/CardEntrada.vue';

const entradaViewEmit = defineEmits(['stored', 'updated', 'deleted'])
const props = defineProps({ entradas: Object, filtered_entradas: Object, show_filtered: Boolean })
var data_entradas = ref(Object.values(props.entradas))

const formAddEntrada = useForm({
    titulo: '',
    valor: '',
    date: '',
    status: '0',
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

const submitFormEntrada = () => {
    formAddEntrada.processing = true

    axios.post(route('api.financeiro.add.entrada'), {
        titulo: formAddEntrada.titulo,
        valor: formAddEntrada.valor,
        date: formAddEntrada.date,
        status: formAddEntrada.status
    }).then(response => {
        if(response.data.status == 'success'){
            formAddEntrada.reset()
            closeAddForm('entrada')

            data_entradas.value[data_entradas.value.length] = response.data.nova_entrada

            entradaViewEmit('stored', {
                origin: 'entrada',
                date: response.data.nova_entrada.date,
                valor: response.data.nova_entrada.valor
            })
        } else {
            formAddEntrada.errors = response.data.errors
        }
    }).finally(() => {
        formAddEntrada.processing = false;
    });
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

function handleUpdate(ev){
    entradaViewEmit('updated', {origin: 'entrada', data: ev.data, diff_value: ev.diff_value})
}

function handleDelete(deleted_entrada_id){
    const entrada_excluida = data_entradas.value.find(entrada => entrada.id == deleted_entrada_id)

    entradaViewEmit('deleted', {
        origin: 'entrada',
        date: entrada_excluida.date,
        valor: entrada_excluida.valor
    })

    const index = data_entradas.value.indexOf(entrada_excluida)
    data_entradas.value.splice(index, 1)
}
</script>

<template>
    <div class="w-full space-y-3">
        <div class="flex justify-end space-x-2">
            <AuraRegularButton @click="showAddForm('entrada')" id="botao_abrir_entrada">
                <p>Adicionar Entrada</p>
            </AuraRegularButton>

            <button @click="closeAddForm('entrada')"
                class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                id="botao_fechar_entrada">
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
        <div class="w-full bg-white rounded-2xl p-4 shadow-md hidden opacity-0 transition duration-300" id="form_adicionar_entrada">
            <form @submit.prevent="submitFormEntrada" class="space-y-4">
                <!-- Titulo da entrada -->
                <div>
                    <InputLabel for="titulo" value="Dê um título à essa entrada (máximo 25 caracteres)" />
                    <TextInput
                        id="titulo"
                        v-model="formAddEntrada.titulo"
                        type="text"
                        class="mt-1 block w-full"
                        maxlength="25"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddEntrada.errors.titulo)" />
                </div>

                <!-- Data da entrada -->
                <div>
                    <InputLabel for="date" value="Quando ocorreu/ocorrerá essa entrada?" />
                    <TextInput
                        id="date"
                        v-model="formAddEntrada.date"
                        type="text"
                        v-mask-date.br
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddEntrada.errors.date)" />
                </div>

                <!-- Valor da entrada -->
                <div>
                    <InputLabel for="valor" value="Valor da entrada" />
                    <TextInput
                        id="valor"
                        v-model="formAddEntrada.valor"
                        type="text"
                        v-mask-decimal.br="2"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddEntrada.errors.valor)" />
                </div>

                <!-- Status da entrada -->
                <div>
                    <InputLabel for="status" value="Status do pagamento" />
                    <select v-model="formAddEntrada.status" class="w-full rounded-xl bg-gray-200 border-none">
                        <option value="0">Pendente</option>
                        <option value="1">Realizado</option>
                    </select>
                    <InputError class="mt-2" :message="errorFormat(formAddEntrada.errors.status)" />
                </div>

                <div class="w-full flex justify-end">
                    <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAddEntrada.processing }" :disabled="formAddEntrada.processing">
                        <p>Adicionar Entrada</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>

        <div v-if="show_filtered == true">
            <div v-if="Object.values(filtered_entradas).length > 0" class="grid grid-cols-1 gap-3">
                <div v-for="entrada in filtered_entradas" :key="entrada">
                    <CardEntrada :entrada="entrada" @deleted="handleDelete" @updated="handleUpdate"/>
                </div>
            </div>
            <div v-else class="mx-3">
                <p class="w-full mt-8 text-center">Nenhum registro foi encontrado entre as datas escolhidas...</p>
            </div>
        </div>

        <div v-else>
            <div v-if="data_entradas.length > 0" class="grid grid-cols-1 gap-3">
                <div v-for="entrada in data_entradas" :key="entrada">
                    <CardEntrada :entrada="entrada" @deleted="handleDelete" @updated="handleUpdate"/>
                </div>
            </div>
            <div v-else class="mx-3">
                <p class="w-full mt-8 text-center">Você ainda não possui entradas adicionadas :(</p>
            </div>
        </div>
    </div>
</template>

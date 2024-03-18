<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import DangerButton from '@/Components/DangerButton.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ entrada: Object })
var loaded_entrada = props.entrada
const entradaEmit = defineEmits(['deleted', 'updated'])

const formEditEntrada = useForm({
    titulo: `${loaded_entrada.titulo}`,
    valor: `${valorFormatted(loaded_entrada.valor)}`,
    date: `${loaded_entrada.date}`,
    status: `${loaded_entrada.status}`,
    processing: false,
})

function openEditEntrada(){
    var card_entrada = document.getElementById('entrada_' + props.entrada.id)
    var form_edit_entrada = document.getElementById('form_edit_entrada_' + props.entrada.id)

    card_entrada.classList.add('opacity-0')

    setTimeout(() => {
        card_entrada.classList.add('hidden')
        card_entrada.classList.remove('opacity-0')

        form_edit_entrada.classList.remove('hidden')
    }, 301)
}

function closeEditEntrada(){
    var card_entrada = document.getElementById('entrada_' + props.entrada.id)
    var form_edit_entrada = document.getElementById('form_edit_entrada_' + props.entrada.id)

    form_edit_entrada.classList.add('opacity-0')

    setTimeout(() => {
        form_edit_entrada.classList.add('hidden')
        form_edit_entrada.classList.remove('opacity-0')

        card_entrada.classList.remove('hidden')
    }, 301)
}

const updateEntrada = () => {
    axios.put(route('api.financeiro.update.entrada', props.entrada.id), {
        titulo: formEditEntrada.titulo,
        date: formEditEntrada.date,
        valor: formEditEntrada.valor,
        status: formEditEntrada.status,
    }).then(response => {
        if(response.data.status == 'success'){
            const valorAntigo = loaded_entrada.valor
            const valorNovo = response.data.entrada_atualizada.valor

            entradaEmit('updated', {
                origin: 'entrada',
                diff_value: valorNovo - valorAntigo,
                data: response.data.entrada_atualizada
            })

            formEditEntrada.errors = []
            loaded_entrada.titulo = response.data.entrada_atualizada.titulo
            loaded_entrada.date = response.data.entrada_atualizada.date
            loaded_entrada.valor = valorNovo
            loaded_entrada.status = response.data.entrada_atualizada.status
            closeEditEntrada()
        } else {
            formEditEntrada.errors = response.data.errors
        }
    })
}

const hideDeletedEntrada = () => {
    var card_entrada = document.getElementById('entrada_' + props.entrada.id)

    card_entrada.classList.add('opacity-0')

    setTimeout(() => {
        card_entrada.classList.add('hidden')
        card_entrada.classList.remove('opacity-0')
    }, 301)
}

function deleteEntrada(){
    axios.delete(route('api.financeiro.delete.entrada', props.entrada.id)).then(() => {
        closeEditEntrada()

        setTimeout(() => {
            entradaEmit('deleted', {id: props.entrada.id})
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

function valorFormatted(valor){
    const formatador = new Intl.NumberFormat("pt-BR", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return formatador.format(valor);
}
</script>

<template>
    <div class="bg-white shadow-md rounded-2xl sm:mx-0 p-2 hover:bg-gray-200 hover:shadow-none cursor-pointer transition duration-300"
    :id="'entrada_' + loaded_entrada.id" @click="openEditEntrada(loaded_entrada.id)">
        <div class="w-full flex flex-row items-center space-x-4">
            <img v-if="loaded_entrada.status == 1" src="../../../../public/icons/icone_entrada_realizada.png" alt="entrada_realizada"
            class="h-14 w-14 rounded-xl shadow-md inline-block object-cover flex-shrink-0">
            <img v-if="loaded_entrada.status == 0" src="../../../../public/icons/icone_entrada_pendente.png" alt="entrada_pendente"
            class="h-14 w-14 rounded-xl shadow-md inline-block object-cover flex-shrink-0">

            <div class="w-full flex flex-row justify-between items-center">
                <div>
                    <p class="font-semibold text-lg">{{ loaded_entrada.titulo }}</p>
                    <p class="w-full text-gray-500 text-base">R$ {{ valorFormatted(loaded_entrada.valor) }}</p>
                </div>
                <div>
                    <p class="w-full text-gray-500 text-sm">{{ loaded_entrada.date }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Edit Entrada -->
    <div class="hidden bg-white shadow-md rounded-2xl sm:mx-0 p-4 transition duration-300" :id="'form_edit_entrada_' + loaded_entrada.id">
        <div class="flex justify-end space-x-2">
            <button @click="closeEditEntrada(loaded_entrada.id)"
                class="rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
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
        <form @submit.prevent="updateEntrada" class="space-y-4">
            <!-- Titulo da entrada -->
            <div>
                <InputLabel for="titulo" value="Dê um título à essa entrada (máximo 25 caracteres)" />
                <TextInput
                    id="titulo"
                    v-model="formEditEntrada.titulo"
                    type="text"
                    class="mt-1 block w-full"
                    maxlength="25"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditEntrada.errors.titulo)" />
            </div>

            <!-- Data da entrada -->
            <div>
                <InputLabel for="date" value="Quando ocorreu/ocorrerá essa entrada?" />
                <TextInput
                    id="date"
                    v-model="formEditEntrada.date"
                    type="text"
                    v-mask-date.br
                    class="mt-1 block w-full"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditEntrada.errors.date)" />
            </div>

            <!-- Valor da entrada -->
            <div>
                <InputLabel for="valor" value="Valor da entrada" />
                <TextInput
                    id="valor"
                    v-model="formEditEntrada.valor"
                    type="text"
                    v-mask-decimal.br="2"
                    class="mt-1 block w-full"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditEntrada.errors.valor)" />
            </div>

            <!-- Status da entrada -->
            <div>
                <InputLabel for="status" value="Status do pagamento" />
                <select v-model="formEditEntrada.status" class="w-full rounded-xl bg-gray-200 border-none">
                    <option value="0">Pendente</option>
                    <option value="1">Realizado</option>
                </select>
                <InputError class="mt-2" :message="errorFormat(formEditEntrada.errors.status)" />
            </div>

            <div class="w-full flex justify-end space-x-2">
                <DangerButton @click="deleteEntrada">Apagar Entrada</DangerButton>
                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formEditEntrada.processing }" :disabled="formEditEntrada.processing">
                    <p>Editar Entrada</p>
                </AuraRegularButton>
            </div>
        </form>
    </div>
</template>

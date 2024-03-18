<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import DangerButton from '@/Components/DangerButton.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ saida: Object })
var loaded_saida = props.saida
const saidaEmit = defineEmits(['deleted', 'updated'])

const formEditSaida = useForm({
    titulo: `${loaded_saida.titulo}`,
    valor: `${valorFormatted(loaded_saida.valor)}`,
    date: `${loaded_saida.date}`,
    status: `${loaded_saida.status}`,
    processing: false,
})

function openEditSaida(){
    var card_saida = document.getElementById('saida_' + props.saida.id)
    var form_edit_saida = document.getElementById('form_edit_saida_' + props.saida.id)

    card_saida.classList.add('opacity-0')

    setTimeout(() => {
        card_saida.classList.add('hidden')
        card_saida.classList.remove('opacity-0')

        form_edit_saida.classList.remove('hidden')
    }, 301)
}

function closeEditSaida(){
    var card_saida = document.getElementById('saida_' + props.saida.id)
    var form_edit_saida = document.getElementById('form_edit_saida_' + props.saida.id)

    form_edit_saida.classList.add('opacity-0')

    setTimeout(() => {
        form_edit_saida.classList.add('hidden')
        form_edit_saida.classList.remove('opacity-0')

        card_saida.classList.remove('hidden')
    }, 301)
}

const updateSaida = () => {
    axios.put(route('api.financeiro.update.saida', props.saida.id), {
        titulo: formEditSaida.titulo,
        date: formEditSaida.date,
        valor: formEditSaida.valor,
        status: formEditSaida.status,
    }).then(response => {
        if(response.data.status == 'success'){
            const valorAntigo = loaded_saida.valor
            const valorNovo = response.data.saida_atualizada.valor

            saidaEmit('updated', {
                origin: 'saida',
                diff_value: valorNovo - valorAntigo,
                data: response.data.saida_atualizada
            })

            formEditSaida.errors = []
            loaded_saida.titulo = response.data.saida_atualizada.titulo
            loaded_saida.date = response.data.saida_atualizada.date
            loaded_saida.valor = valorNovo
            loaded_saida.status = response.data.saida_atualizada.status
            closeEditSaida()
        } else {
            formEditSaida.errors = response.data.errors
        }
    })
}

const hideDeletedSaida = () => {
    var card_saida = document.getElementById('saida_' + props.saida.id)

    card_saida.classList.add('opacity-0')

    setTimeout(() => {
        card_saida.classList.add('hidden')
        card_saida.classList.remove('opacity-0')
    }, 301)
}

function deleteSaida(){
    axios.delete(route('api.financeiro.delete.saida', props.saida.id)).then(() => {
        closeEditSaida()

        setTimeout(() => {
            saidaEmit('deleted', {id: props.saida.id})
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
    :id="'saida_' + loaded_saida.id" @click="openEditSaida(loaded_saida.id)">
        <div class="w-full flex flex-row items-center space-x-4">
            <img v-if="loaded_saida.status == 1" src="../../../../public/icons/icone_saida_realizada.png" alt="saida_realizada"
            class="h-14 w-14 rounded-xl shadow-md inline-block object-cover flex-shrink-0">
            <img v-if="loaded_saida.status == 0" src="../../../../public/icons/icone_saida_pendente.png" alt="saida_pendente"
            class="h-14 w-14 rounded-xl shadow-md inline-block object-cover flex-shrink-0">

            <div class="w-full flex flex-row justify-between items-center">
                <div>
                    <p class="font-semibold text-lg">{{ loaded_saida.titulo }}</p>
                    <p class="w-full text-gray-500 text-base">R$ {{ valorFormatted(loaded_saida.valor) }}</p>
                </div>
                <div>
                    <p class="w-full text-gray-500 text-sm">{{ loaded_saida.date }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Edit Saida -->
    <div class="hidden bg-white shadow-md rounded-2xl sm:mx-0 p-4 transition duration-300" :id="'form_edit_saida_' + loaded_saida.id">
        <div class="flex justify-end space-x-2">
            <button @click="closeEditSaida(loaded_saida.id)"
                class="rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
                id="botao_fechar_saida">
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
        <form @submit.prevent="updateSaida" class="space-y-4">
            <!-- Titulo da saida -->
            <div>
                <InputLabel for="titulo" value="Dê um título à essa saida (máximo 25 caracteres)" />
                <TextInput
                    id="titulo"
                    v-model="formEditSaida.titulo"
                    type="text"
                    class="mt-1 block w-full"
                    maxlength="25"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditSaida.errors.titulo)" />
            </div>

            <!-- Data da saida -->
            <div>
                <InputLabel for="date" value="Quando ocorreu/ocorrerá essa saida?" />
                <TextInput
                    id="date"
                    v-model="formEditSaida.date"
                    type="text"
                    v-mask-date.br
                    class="mt-1 block w-full"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditSaida.errors.date)" />
            </div>

            <!-- Valor da saida -->
            <div>
                <InputLabel for="valor" value="Valor da saida" />
                <TextInput
                    id="valor"
                    v-model="formEditSaida.valor"
                    type="text"
                    v-mask-decimal.br="2"
                    class="mt-1 block w-full"
                    required
                />
                <InputError class="mt-2" :message="errorFormat(formEditSaida.errors.valor)" />
            </div>

            <!-- Status da saida -->
            <div>
                <InputLabel for="status" value="Status do pagamento" />
                <select v-model="formEditSaida.status" class="w-full rounded-xl bg-gray-200 border-none">
                    <option value="0">Pendente</option>
                    <option value="1">Realizado</option>
                </select>
                <InputError class="mt-2" :message="errorFormat(formEditSaida.errors.status)" />
            </div>

            <div class="w-full flex justify-end space-x-2">
                <DangerButton @click="deleteSaida">Apagar Saida</DangerButton>
                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formEditSaida.processing }" :disabled="formEditSaida.processing">
                    <p>Editar Saida</p>
                </AuraRegularButton>
            </div>
        </form>
    </div>
</template>

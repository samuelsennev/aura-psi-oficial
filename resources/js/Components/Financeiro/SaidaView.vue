<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import CardSaida from '@/Components/Financeiro/CardSaida.vue'

const saidaViewEmit = defineEmits(['stored', 'updated', 'deleted'])
const props = defineProps({ saidas: Object, filtered_saidas: Object, show_filtered: Boolean })
var data_saidas = ref(Object.values(props.saidas))

const formAddSaida = useForm({
    titulo: '',
    date: '',
    valor: '',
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

const submitFormSaida = () => {
    formAddSaida.processing = true

    axios.post(route('api.financeiro.add.saida'), {
        titulo: formAddSaida.titulo,
        date: formAddSaida.date,
        valor: formAddSaida.valor,
        status: formAddSaida.status
    }).then(response => {
        if(response.data.status == 'success'){
            formAddSaida.reset();
            closeAddForm('saida');

            data_saidas.value[data_saidas.value.length] = response.data.nova_saida;
            saidaViewEmit('stored', {
                origin: 'saida',
                date: response.data.nova_saida.date,
                valor: response.data.nova_saida.valor
            })
        } else {
            formAddSaida.errors = response.data.errors;
        }
    }).finally(() => {
        formAddSaida.processing = false;
    });
};

// Form's Error Formatter
function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

function handleUpdate(ev){
    saidaViewEmit('updated', {origin: 'saida', data: ev.data, diff_value: ev.diff_value})
}

function handleDelete(deleted_saida_id){
    const saida_excluida = data_saidas.value.find(saida => saida.id == deleted_saida_id)

    saidaViewEmit('deleted', {
        origin: 'saida',
        date: saida_excluida.date,
        valor: saida_excluida.valor
    })

    const index = data_saidas.value.indexOf(saida_excluida)
    data_saidas.value.splice(index, 1)
}
</script>

<template>

    <div class="w-full space-y-3">
        <div class="flex justify-end space-x-2">
            <AuraRegularButton @click="showAddForm('saida')" id="botao_abrir_saida">
                <p>Adicionar Saída</p>
            </AuraRegularButton>

            <button @click="closeAddForm('saida')"
                class="hidden rounded-full p-1 bg-gray-200 text-gray-500 hover:bg-gray-400 hover:text-gray-600 transition duration-300"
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

        <!-- Form - Adicionar Saída -->
        <div class="w-full bg-white rounded-2xl p-4 shadow-md hidden" id="form_adicionar_saida">
            <form @submit.prevent="submitFormSaida" class="space-y-4">
                <!-- Titulo da saida -->
                <div>
                    <InputLabel for="titulo" value="Dê um título à essa saida" />
                    <TextInput
                        id="titulo"
                        v-model="formAddSaida.titulo"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddSaida.errors.titulo)" />
                </div>

                <!-- Data da saida -->
                <div>
                    <InputLabel for="data" value="Quando ocorreu/ocorrerá essa saida?" />
                    <TextInput
                        id="data"
                        v-model="formAddSaida.date"
                        type="text"
                        v-mask-date.br
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddSaida.errors.date)" />
                </div>

                <!-- Valor da saida -->
                <div>
                    <InputLabel for="valor" value="Valor da saida" />
                    <TextInput
                        id="valor"
                        v-model="formAddSaida.valor"
                        type="text"
                        v-mask-decimal.br="2"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError class="mt-2" :message="errorFormat(formAddSaida.errors.valor)" />
                </div>

                <!-- Status da saida -->
                <div>
                    <InputLabel for="status" value="Status do pagamento" />
                    <select v-model="formAddSaida.status" class="w-full rounded-xl bg-gray-200 border-none">
                        <option value="0">Pendente</option>
                        <option value="1">Realizado</option>
                    </select>
                    <InputError class="mt-2" :message="errorFormat(formAddSaida.errors.status)" />
                </div>
                <div class="w-full flex justify-end">
                    <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': formAddSaida.processing }" :disabled="formAddSaida.processing">
                        <p>Adicionar Saída</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>

        <div v-if="show_filtered == true">
            <div v-if="Object.values(filtered_saidas).length > 0" class="grid grid-cols-1 gap-3">
                <div v-for="saida in filtered_saidas" :key="saida">
                    <CardSaida :saida="saida" @deleted="handleDelete" @updated="handleUpdate"/>
                </div>
            </div>
            <div v-else class="mx-3">
                <p class="w-full mt-8 text-center">Nenhum registro foi encontrado entre as datas escolhidas...</p>
            </div>
        </div>

        <div v-else>
            <div v-if="data_saidas.length > 0" class="grid grid-cols-1 gap-3">
                <div v-for="saida in data_saidas" :key="saida">
                    <CardSaida :saida="saida" @deleted="handleDelete" @updated="handleUpdate"/>
                </div>
            </div>
            <div v-else class="mx-3">
                <p class="w-full mt-8 text-center">Você ainda não possui saidas adicionadas :(</p>
            </div>
        </div>
    </div>
</template>

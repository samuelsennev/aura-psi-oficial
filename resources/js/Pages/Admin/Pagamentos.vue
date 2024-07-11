<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';
import { ref } from 'vue';

const props = defineProps({
    pagamentos: Object
})

const formatarData = (data_completa) => {
    return data_completa.split('-')['2'] + '/' + data_completa.split('-')['1'] + '/' + data_completa.split('-')['0'];
};

const formatarNomePsi = (nome_completo) => {
    // primeiro nome + ultimo nome
    var nome_completo = nome_completo.split(' ');
    return nome_completo[0] + ' ' + nome_completo[nome_completo.length - 1];
};

const form = useForm({
    id_pagamento: '',
    status: '',
});

const showStatusModal = ref(false);
const openStatusModal = (pagamentoId) => {
    showStatusModal.value = true;

    var pagamento = props.pagamentos.find(pagamento => pagamento.id == pagamentoId);
    form.id_pagamento = pagamento.id;
    form.status = pagamento.status;
};

const changeStatusPagamento = () => {
    form.processing = true;

    axios.put(route('api.admin.update.pagamento.status', form.id_pagamento), {
        status: form.status
    }).then(response => {
        if (response.data.status == 'success') {
            form.processing = false;
            showStatusModal.value = false;

            const pagamento = props.pagamentos.find(pagamento => pagamento.id == form.id_pagamento);
            pagamento.status = form.status;
            pagamento.data_pagamento = response.data.pagamento.data_pagamento;

            console.log(pagamento.data_pagamento)
        }
    }).catch(error => {
        form.processing = false;
        form.errors = error.response.data.errors || {};
    });
};
</script>

<template>
    <AppLayout title="Admin - Pagamentos">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Pagamentos das sessões
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-3">
                <!-- Modal Add Compromisso -->
                <Modal :show="showStatusModal" @close="showStatusModal=false">
                    <div class="w-full p-4 bg-white rounded-2xl space-y-4">
                        <p class="w-full font-bold">Status desse pagamento</p>

                        <form @submit.prevent="changeStatusPagamento()" class="space-y-4">
                            <InputLabel for="status" label="Status">
                                <select v-model="form.status" id="status" name="status" class="w-full hover:cursor-pointer rounded-md border-gray-300 focus:ring-0">
                                    <option value="0">Não notificado</option>
                                    <option value="1">Notificado</option>
                                    <option value="2">Realizado</option>
                                    <option value="3">Pendente</option>
                                    <option value="4">Abonado</option>
                                </select>
                            </InputLabel>

                            <InputError :message="form.errors.status" class="mt-2" />

                            <div class="w-full flex items-center justify-end">
                                <div class="flex items-center justify-between space-x-2">
                                    <button type="button" class="hover:bg-gray-200 p-2 px-4 rounded-xl text-sm transition duration-300" @click="showStatusModal=false">
                                        <p>Cancelar</p>
                                    </button>
                                    <AuraRegularButton type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                        <p>Salvar</p>
                                    </AuraRegularButton>
                                </div>
                            </div>
                        </form>
                    </div>
                </Modal>
                <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-1">
                    <div class="w-full grid grid-cols-6 border-b pb-1">
                        <div>
                            <p class="text-center">Psi</p>
                        </div>
                        <div>
                            <p class="text-center">Paciente</p>
                        </div>
                        <div>
                            <p class="text-center">Data de cobrança</p>
                        </div>
                        <div>
                            <p class="text-center">Data do pagamento</p>
                        </div>
                        <div>
                            <p class="text-center">Status</p>
                        </div>
                        <div>
                            <p class="text-center">Automatizado</p>
                        </div>
                    </div>

                    <div v-for="pagamento in pagamentos" :key="pagamento" class="w-full grid grid-cols-6 items-center">
                        <div class="p-1">
                            <p class="text-center">{{ formatarNomePsi(pagamento.paciente.psicologo.nome) }}</p>
                        </div>
                        <div class="p-1">
                            <p class="text-center">{{ pagamento.paciente.nome }}</p>
                        </div>
                        <div class="p-1">
                            <p class="text-center">{{ formatarData(pagamento.data_cobranca) }}</p>
                        </div>
                        <div class="p-1">
                            <p v-if="pagamento.data_pagamento != null" class="text-center">{{ formatarData(pagamento.data_pagamento) }}</p>
                            <p v-else class="text-center">Não realizado</p>
                        </div>
                        <div class="p-1">
                            <div v-if="pagamento.status == '0'" class="rounded-md hover:cursor-pointer hover:bg-gray-400 transition duration-300" @click="openStatusModal(pagamento.id)">
                                <p class="text-center">Não notificado</p>
                            </div>
                            <div v-else-if="pagamento.status == '1'" class="bg-indigo-500 text-white rounded-md hover:cursor-pointer hover:bg-indigo-700 transition duration-300" @click="openStatusModal(pagamento.id)">
                                <p class="text-center">Notificado</p>
                            </div>
                            <div v-else-if="pagamento.status == '2'" class="bg-green-500 text-white rounded-md hover:cursor-pointer hover:bg-green-700 transition duration-300" @click="openStatusModal(pagamento.id)">
                                <p class="text-center">Realizado</p>
                            </div>
                            <div v-else-if="pagamento.status == '3'" class="bg-amber-500 text-white rounded-md hover:cursor-pointer hover:bg-amber-700 transition duration-300" @click="openStatusModal(pagamento.id)">
                                <p class="text-center">Pendente</p>
                            </div>
                            <div v-else-if="pagamento.status == '4'" class="bg-red-500 text-white rounded-md hover:cursor-pointer hover:bg-red-700 transition duration-300" @click="openStatusModal(pagamento.id)">
                                <p class="text-center">Abonado</p>
                            </div>
                        </div>
                        <div class="p-1">
                            <div v-if="pagamento.paciente.automatizado == '1' && pagamento.paciente.notificar_pagamento == '1'" class="bg-green-500 rounded-md">
                                <p class="text-center text-white">Sim</p>
                            </div>
                            <div v-else class="bg-gray-200 rounded-md">
                                <p class="text-center">Não</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

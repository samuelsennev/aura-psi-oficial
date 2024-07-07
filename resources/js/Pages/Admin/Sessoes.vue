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
    sessoes: Object
})

const formatarData = (i, data_completa, horario_inicio) => {
    const daysOfWeek = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"];
    const selectedDate = daysOfWeek[i];

    return selectedDate + ' (' + data_completa.split('-')['2'] + '/' + data_completa.split('-')['1'] + ') - ' + horario_inicio;
};

const formatarNomePsi = (nome_completo) => {
    // primeiro nome + ultimo nome
    var nome_completo = nome_completo.split(' ')[0] + ' ' + nome_completo.split(' ')[nome_completo.split(' ').length - 1];
    return nome_completo.split(' ')[0];
};

const form = useForm({
    id_sessao: '',
    status: '',
});

const showStatusModal = ref(false);
const openStatusModal = (sessaoId) => {
    showStatusModal.value = true;

    var sessao = props.sessoes.find(sessao => sessao.id == sessaoId);
    form.id_sessao = sessao.id;
    form.status = sessao.status;
};

const changeStatusSessao = () => {
    form.processing = true;

    axios.put(route('api.admin.update.sessao.status', form.id_sessao), {
        status: form.status
    }).then(response => {
        if (response.data.status == 'success') {
            form.processing = false;
            showStatusModal.value = false;

            const sessao = props.sessoes.find(sessao => sessao.id == form.id_sessao);
            sessao.status = form.status;
        }
    }).catch(error => {
        form.processing = false;
        form.errors = error.response.data.errors || {};
    });
};
</script>

<template>
    <AppLayout title="Admin - Sessoes">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Confirmações das sessões
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-3">
                <!-- Modal Add Compromisso -->
                <Modal :show="showStatusModal" @close="showStatusModal=false">
                    <div class="w-full p-4 bg-white rounded-2xl space-y-4">
                        <p class="w-full font-bold">Status dessa sessao</p>

                        <form @submit.prevent="changeStatusSessao()" class="space-y-4">
                            <InputLabel for="status" label="Status">
                                <select v-model="form.status" id="status" name="status" class="w-full hover:cursor-pointer rounded-md border-gray-300 focus:ring-0">
                                    <option value="0">Não notificada</option>
                                    <option value="1">Notificada</option>
                                    <option value="2">Confirmada</option>
                                    <option value="3">Reagendada</option>
                                    <option value="4">Cancelada</option>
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
                    <div class="w-full grid grid-cols-5 border-b pb-1">
                        <div>
                            <p class="text-center">Psi</p>
                        </div>
                        <div>
                            <p class="text-center">Paciente</p>
                        </div>
                        <div>
                            <p class="text-center">Data</p>
                        </div>
                        <div>
                            <p class="text-center">Status</p>
                        </div>
                        <div>
                            <p class="text-center">Automatizado</p>
                        </div>
                    </div>

                    <div v-for="sessao in sessoes" :key="sessao" class="w-full grid grid-cols-5 items-center">
                        <div class="p-1">
                            <p class="text-center">{{ formatarNomePsi(sessao.paciente.psicologo.nome) }}</p>
                        </div>
                        <div class="p-1">
                            <p class="text-center">{{ sessao.paciente.nome }}</p>
                        </div>
                        <div class="p-1">
                            <p class="text-center">{{ formatarData(sessao.dia_da_semana, sessao.data_formatada, sessao.horario_inicio) }}</p>
                        </div>
                        <div class="p-1">
                            <div v-if="sessao.status == '0'" class="rounded-md hover:cursor-pointer hover:bg-gray-400 transition duration-300" @click="openStatusModal(sessao.id)">
                                <p class="text-center">Não notificada</p>
                            </div>
                            <div v-else-if="sessao.status == '1'" class="bg-indigo-500 text-white rounded-md hover:cursor-pointer hover:bg-indigo-700 transition duration-300" @click="openStatusModal(sessao.id)">
                                <p class="text-center">Notificada</p>
                            </div>
                            <div v-else-if="sessao.status == '2'" class="bg-green-500 text-white rounded-md hover:cursor-pointer hover:bg-green-700 transition duration-300" @click="openStatusModal(sessao.id)">
                                <p class="text-center">Confirmada</p>
                            </div>
                            <div v-else-if="sessao.status == '3'" class="bg-amber-500 text-white rounded-md hover:cursor-pointer hover:bg-amber-700 transition duration-300" @click="openStatusModal(sessao.id)">
                                <p class="text-center">Reagendada</p>
                            </div>
                            <div v-else-if="sessao.status == '4'" class="bg-red-500 text-white rounded-md hover:cursor-pointer hover:bg-red-700 transition duration-300" @click="openStatusModal(sessao.id)">
                                <p class="text-center">Cancelada</p>
                            </div>
                        </div>
                        <div class="p-1">
                            <div v-if="sessao.paciente.automatizado == '1' && sessao.paciente.notificar_sessao == '1'" class="bg-green-500 rounded-md">
                                <p class="text-center text-white">Sim</p>
                            </div>
                            <div v-else class="bg-gray-200 rounded-md">
                                <p class="text-center text-white">Não</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

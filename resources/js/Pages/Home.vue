<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';

const props = defineProps({
    pacientes: Object,
});

const converterParaDiaDaSemana = (i) => {
    const daysOfWeek = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"];
    return daysOfWeek[i];
};

const getStatusPagamento = (pacienteId, sessaoId) => {
    // Procurar pagamento que tenha o id da sessão igual à sessaoId
    const pagamento = props.pacientes.find(paciente => paciente.id == pacienteId).pagamentos.find(pagamento => pagamento.sessao_id == sessaoId);
    return pagamento.status;
};

const getPresenca = (pacienteId, sessaoId) => {
    // Procurar paciente que tenha o id igual à pacienteId e com base nesse paciente, encontrar a frequência dele na sessão com id igual à sessaoId
    const paciente = props.pacientes.find(paciente => paciente.id == pacienteId);
    const frequencia = paciente.frequencias.find(frequencia => frequencia.sessao_id == sessaoId);
    return frequencia.presente;
};

const getStatusAutomacao = (pacienteId) => {
    // Procurar paciente automatizado que tenha o id igual à pacienteId
    const pacienteAutomatizado = props.pacientes.find(paciente => paciente.id == pacienteId).automatizado;
    return pacienteAutomatizado != null ? '1' : '0';
};

const adicionarPresenca = (pacienteId, sessaoId) => {
    axios.put(route('api.add.frequencia', {'id_paciente': pacienteId, 'id_sessao': sessaoId}), {
        paciente_id: pacienteId,
        sessao_id: sessaoId,
    });
}

const adicionarPacienteNaAutomacao = (pacienteId) => {
    axios.put(route('api.update.paciente.automacao', {'id_paciente': pacienteId}), {
        paciente_id: pacienteId,
    }).then(response => {
        if(response.data.action == 'add'){
            // Marcar todos os checkboxes da automacao desse paciente
            const checkboxes = document.querySelectorAll(`input[type="checkbox"][data-paciente-id="${pacienteId}"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        } else {
            // Desmarcar todos os checkboxes da automacao desse paciente
            const checkboxes = document.querySelectorAll(`input[type="checkbox"][data-paciente-id="${pacienteId}"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        }
    })
}

const pacientesOrdenados = () => {
    // Ordenar os pacientes por data e horário da sessão
    return props.pacientes.sort((a, b) => {
        const sessaoA = a.sessoes[0];
        const sessaoB = b.sessoes[0];

        const dataA = new Date(sessaoA.data_formatada);
        const dataB = new Date(sessaoB.data_formatada);

        if (dataA < dataB) {
            return -1;
        }
        if (dataA > dataB) {
            return 1;
        }

        if (sessaoA.horario_inicio < sessaoB.horario_inicio) {
            return -1;
        }
        if (sessaoA.horario_inicio > sessaoB.horario_inicio) {
            return 1;
        }

        return 0;
    });
};

var showCalendar = ref(false);
const formUpdateSessao = useForm({
    sessao_id: null,
    data_sessao: null,
    horario_inicio: null,
    horario_termino: null,
});

const openCalendar = (sessaoId) => {
    showCalendar.value = true;

    // Find the sessao with the given sessaoId
    const sessao = props.pacientes.reduce((acc, paciente) => {
        const sessao = paciente.sessoes.find(sessao => sessao.id == sessaoId);
        if (sessao) {
            return sessao;
        }
        return acc;
    }, null);

    formUpdateSessao.sessao_id = sessao.id;
    let data_sessao = new Date(sessao.data_formatada);
    data_sessao = data_sessao.toISOString().split('T')[0];
    formUpdateSessao.data_sessao = data_sessao;
    formUpdateSessao.horario_inicio = sessao.horario_inicio;
    formUpdateSessao.horario_termino = sessao.horario_termino;
};

const updateSessao = () => {
    const sessao = props.pacientes.reduce((acc, paciente) => {
        const sessao = paciente.sessoes.find(sessao => sessao.id == formUpdateSessao.sessao_id);
        if (sessao) {
            return sessao;
        }
        return acc;
    }, null);

    formUpdateSessao.processing = true;

    axios.put(route('api.update.sessao', {'id_paciente': sessao.paciente_id, 'id_sessao': sessao.id}), {
        data_sessao: formUpdateSessao.data_sessao,
        horario_inicio: formUpdateSessao.horario_inicio,
        horario_termino: formUpdateSessao.horario_termino,
    }).then(response => {
        if (response.data.status == 'success') {
            // Update the sessao in the pacientes array
            const paciente = props.pacientes.find(paciente => paciente.id == sessao.paciente_id);
            const sessaoIndex = paciente.sessoes.findIndex(sessao_paciente => sessao.id == sessao_paciente.id);
            paciente.sessoes[sessaoIndex].dia_da_semana = response.data.sessao_atualizada.dia_da_semana;
            paciente.sessoes[sessaoIndex].data_formatada = response.data.sessao_atualizada.data_formatada;
            paciente.sessoes[sessaoIndex].horario_inicio = response.data.sessao_atualizada.horario_inicio;
            paciente.sessoes[sessaoIndex].horario_termino = response.data.sessao_atualizada.horario_termino;
            paciente.sessoes[sessaoIndex].status = response.data.sessao_atualizada.status;

            closeCalendar();
            formUpdateSessao.processing = false;
        } else {
            formUpdateSessao.processing = false;
        }
    });
};

const closeCalendar = () => {
    formUpdateSessao.processing = false;
    formUpdateSessao.data_sessao = null;
    formUpdateSessao.horario_inicio = null;
    formUpdateSessao.horario_termino = null;

    showCalendar.value = false;
};

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}
</script>

<template>
    <AppLayout title="Home">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Olá, {{ $page.props.auth.user.nome.split(' ')[0] }}!
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-2">
                <!-- Modal Add Compromisso -->
                <Modal :show="showCalendar" @close="showCalendar=false">
                    <div class="w-full p-4 bg-white rounded-2xl space-y-4">
                        <p class="w-full font-bold">Editar sessão</p>
                        <form @submit.prevent="updateSessao" class="space-y-4">
                            <!-- Dia da semana -->
                            <div>
                                <InputLabel for="nova_data" :value="'Nova data da sessão'" />
                                <input
                                    id="nova_data"
                                    v-model="formUpdateSessao.data_sessao"
                                    type="date"
                                    class="w-full mt-1 rounded-xl bg-gray-200 border-none"
                                    autofocus
                                    required
                                />
                                <InputError class="mt-2" :message="errorFormat(formUpdateSessao.errors.data_sessao)" />
                            </div>

                            <!-- Horário de início/término -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="w-full">
                                    <InputLabel for="horario_inicio" value="Horário de início da sessão (formato 24h)" />
                                    <TextInput
                                        id="horario_inicio"
                                        v-model="formUpdateSessao.horario_inicio"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autocomplete="horario_inicio"
                                        placeholder="Ex.: 17:00"
                                        maxlength="5"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(formUpdateSessao.errors.horario_inicio)" />
                                </div>

                                <!-- Horário de término -->
                                <div class="w-full">
                                    <InputLabel for="horario_termino" value="Horário de término da sessão (formato 24h)" />
                                    <TextInput
                                        id="horario_termino"
                                        v-model="formUpdateSessao.horario_termino"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autocomplete="horario_termino"
                                        placeholder="Ex.: 18:00"
                                        maxlength="5"
                                    />
                                    <InputError class="mt-2" :message="errorFormat(formUpdateSessao.errors.horario_termino)" />
                                </div>
                            </div>

                            <div class="w-full flex justify-end space-x-2">
                                <button type="button" class="p-3 bg-gray-200 text-sm hover:bg-gray-300 rounded-xl transition duration-300" @click="closeCalendar()">
                                    <p>Cancelar Alterações</p>
                                </button>
                                <AuraRegularButton type="submit" :class="{ 'opacity-25': formUpdateSessao.processing }" :disabled="formUpdateSessao.processing">
                                    <p>Salvar</p>
                                </AuraRegularButton>
                            </div>
                        </form>
                    </div>
                </Modal>
                <div class="w-full bg-white rounded-2xl shadow-md p-4">
                    <div class="w-full grid grid-cols-6 border-b pb-1">
                        <div>
                            <p class="text-center">Paciente</p>
                        </div>
                        <div>
                            <p class="text-center">Data</p>
                        </div>
                        <div>
                            <p class="text-center">Sessão</p>
                        </div>
                        <div>
                            <p class="text-center">Pagamento</p>
                        </div>
                        <div>
                            <p class="text-center">Presença</p>
                        </div>
                        <div>
                            <p class="text-center">Automação</p>
                        </div>
                    </div>

                    <div v-for="paciente in pacientesOrdenados()" :key="paciente" class="w-full">
                        <div v-for="sessao in paciente.sessoes" :key="sessao" class="w-full grid grid-cols-6 items-center">
                            <div class="p-1">
                                <p class="text-center">{{ paciente.nome }}</p>
                            </div>
                            <div class="p-1 hover:cursor-pointer hover:bg-gray-200 transition duration-300" @click="openCalendar(sessao.id)">
                                <p class="text-center">{{
                                    converterParaDiaDaSemana(sessao.dia_da_semana)
                                    + ' (' + sessao.data_formatada.split('-')['2'] + '/' + sessao.data_formatada.split('-')['1']
                                    + ') - ' + sessao.horario_inicio }}</p>
                            </div>
                            <div class="p-1">
                                <div v-if="sessao.status == '0'" class="bg-gray-200 rounded-md">
                                    <p class="text-center">Não notificada</p>
                                </div>
                                <div v-else-if="sessao.status == '1'" class="bg-indigo-300 rounded-md">
                                    <p class="text-center">Notificada</p>
                                </div>
                                <div v-else-if="sessao.status == '2'" class="bg-green-300 rounded-md">
                                    <p class="text-center">Confirmada</p>
                                </div>
                                <div v-else-if="sessao.status == '3'" class="bg-amber-300 rounded-md">
                                    <p class="text-center">Reagendada</p>
                                </div>
                                <div v-else-if="sessao.status == '4'" class="bg-red-400 rounded-md">
                                    <p class="text-center">Cancelada</p>
                                </div>
                            </div>
                            <div class="p-1">
                                <div v-if="getStatusPagamento(paciente.id, sessao.id) == '0'" class="bg-gray-200 rounded-md">
                                    <p class="text-center">Não notificado</p>
                                </div>
                                <div v-else-if="getStatusPagamento(paciente.id, sessao.id) == '1'" class="bg-indigo-300 rounded-md">
                                    <p class="text-center">Notificado</p>
                                </div>
                                <div v-else-if="getStatusPagamento(paciente.id, sessao.id) == '2'" class="bg-green-300 rounded-md">
                                    <p class="text-center">Realizado</p>
                                </div>
                                <div v-else-if="getStatusPagamento(paciente.id, sessao.id) == '3'" class="bg-amber-300 rounded-md">
                                    <p class="text-center">Pendente</p>
                                </div>
                                <div v-else-if="getStatusPagamento(paciente.id, sessao.id) == '4'" class="bg-red-300 rounded-md">
                                    <p class="text-center">Abonado</p>
                                </div>
                            </div>
                            <div class="p-1">
                                <input type="checkbox"
                                    class="text-center hover:cursor-pointer m-1 mx-auto rounded-md flex items-center appearance-none checked:bg-blue-500"
                                    :checked="getPresenca(paciente.id, sessao.id) == '1' ? true : false"
                                    @change="adicionarPresenca(paciente.id, sessao.id)"
                                    />
                            </div>
                            <div class="p-1">
                                <input type="checkbox"
                                    :data-paciente-id="paciente.id"
                                    class="text-center hover:cursor-pointer m-1 mx-auto rounded-md flex items-center appearance-none checked:bg-blue-500"
                                    :checked="paciente.automatizado == '1' ? true : false"
                                    @change="adicionarPacienteNaAutomacao(paciente.id)"
                                    />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

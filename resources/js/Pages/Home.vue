<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';

const props = defineProps({
    pacientes: Object,
});

const converterParaDiaDaSemana = (i) => {
    const daysOfWeek = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"];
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
    axios.post(route('api.add.automacao', {'id_paciente': pacienteId}), {
        paciente_id: pacienteId,
    }).then(response => {
        if(response.data.action == 'add'){
            // Selecionar todos os checkboxes da automacao desse paciente
            const checkboxes = document.querySelectorAll(`input[type="checkbox"][data-paciente-id="${pacienteId}"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        } else {
            // Selecionar todos os checkboxes da automacao desse paciente
            const checkboxes = document.querySelectorAll(`input[type="checkbox"][data-paciente-id="${pacienteId}"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        }
    })
}

const pacientesOrdenados = () => {
    // Create a copy of pacientes to avoid mutating the original array
    const pacientesCopy = [...props.pacientes];

    // Sort pacientes by sessao.dia_da_semana and sessao.horario_inicio
    pacientesCopy.sort((a, b) => {
        const sessaoA = a.sessoes[0];
        const sessaoB = b.sessoes[0];

        // Compare days of the week
        const diasSemana = ["Segunda-feira", "Terça-feira", "Quarta-feira", "Quinta-feira", "Sexta-feira", "Sábado", "Domingo"];
        const indexA = diasSemana.indexOf(sessaoA.dia_da_semana);
        const indexB = diasSemana.indexOf(sessaoB.dia_da_semana);

        if (indexA !== indexB) {
            return indexA - indexB; // Sort by day of the week index
        } else {
            // If days are the same, sort by horario_inicio (assuming it's a time string like 'HH:mm')
            return sessaoA.horario_inicio.localeCompare(sessaoB.horario_inicio);
        }
    });

    return pacientesCopy;
};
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
                <div class="w-full bg-white rounded-2xl shadow-md p-4">
                    <div class="w-full grid grid-cols-6">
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

                    <div v-for="paciente in pacientesOrdenados" :key="paciente" class="w-full">
                        <div v-for="sessao in paciente.sessoes" :key="sessao" class="w-full grid grid-cols-6 items-center">
                            <div class="border p-1">
                                <p class="text-center">{{ paciente.nome }}</p>
                            </div>
                            <div class="border p-1">
                                <p class="text-center">{{ converterParaDiaDaSemana(sessao.dia_da_semana) + ' - ' + sessao.horario_inicio }}</p>
                            </div>
                            <div class="border p-1">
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
                            <div class="border p-1">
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
                            </div>
                            <div class="border p-1">
                                <input type="checkbox"
                                    class="text-center m-1 mx-auto rounded-md flex items-center appearance-none checked:bg-blue-500"
                                    :checked="getPresenca(paciente.id, sessao.id) == '1' ? true : false"
                                    @change="adicionarPresenca(paciente.id, sessao.id)"
                                    />
                            </div>
                            <div class="border p-1">
                                <input type="checkbox"
                                    :data-paciente-id="paciente.id"
                                    class="text-center m-1 mx-auto rounded-md flex items-center appearance-none checked:bg-blue-500"
                                    :checked="getStatusAutomacao(paciente.id) == '1' ? true : false"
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

<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Compromisso from '@/Components/Calendar/Compromisso.vue';

const semanaEmits = defineEmits(['added', 'updated']);

const props = defineProps({
    compromissos: Object,
    weekDays: Array,
    days: Array,
    dayHours: Array,
});

const currentYear = dayjs().year();

// Somente para separar os compromissos pai dos filhos (extensões)
var compromissosPai = ref(Object.values(props.compromissos));
var base_extensoes = JSON.parse(JSON.stringify(compromissosPai.value));

// // Encontra o compromisso pai de um compromisso -> Utilizado para mandar ao Componente Compromisso.vue
// const getCompromissoPai = (compromisso_id) => {
//     let compromisso_pai = compromissosPai.value.find((compromisso) => compromisso.id == compromisso_id);
//     return compromisso_pai;
// }

// Realizar a computação do compromisso para que ele seja exibido corretamente no planner
function computeCompromisso(compromisso){
    // Se a diferença de horário for maior que 1 (default), então o compromisso possui extensões
    let diff_hora = compromisso.horario_termino - compromisso.horario_inicio;

    if(diff_hora < 2){
        compromisso.horario_inicio = props.dayHours[compromisso.horario_inicio];
        compromisso.horario_termino = props.dayHours[compromisso.horario_termino];

        return {0: compromisso};
    }

    // Adiciona as extensões do compromisso com base na diferença de horário (2 horas de duração = 2 extensões)
    let extensao_compromisso = {};
    for (let i = 0; i < diff_hora; i++) {
        extensao_compromisso[i] = JSON.parse(JSON.stringify(compromisso));
        extensao_compromisso[i].horario_inicio = props.dayHours[compromisso.horario_inicio + i];
        extensao_compromisso[i].horario_termino = props.dayHours[compromisso.horario_inicio + i + 1];
    }

    return extensao_compromisso;
}

// Gera as extensões dos compromissos
base_extensoes.forEach((compromisso) => {
    let computedCompromisso = computeCompromisso(compromisso);

    // Se o compromisso possuir extensões, então adiciona cada extensão ao array de compromissos carregados. Caso contrário, adiciona o compromisso normalmente
    if(Object.values(computedCompromisso).length > 1){
        // Remove o compromisso pai da lista de compromissos carregados
        base_extensoes = base_extensoes.filter((comp) => comp.id != computedCompromisso[0].id);

        for (let i = 0; i < Object.keys(computedCompromisso).length; i++) {
            base_extensoes[base_extensoes.length] = computedCompromisso[i];
        }
    } else {
        compromisso = computedCompromisso[0];
    }
});

var extensoes = base_extensoes;

const plannerData = ref({});

// Sincroniza os compromissos carregados com o planner
function syncPlanner(){
    // Cria a primeira e a segunda camada do planner (Dia da Semana e Horário do Dia)
    props.weekDays.forEach((_, index) => {
        plannerData.value[index] = {};
        props.dayHours.forEach((hour) => {
            plannerData.value[index][hour] = {};
        });
    });

    // Adiciona as extensões ao planner de acordo com o dia e horário
    for (let i = 0; i < extensoes.length; i++) {
        let compromisso = extensoes[i];
        let dia = props.weekDays.indexOf(compromisso.data_inicio.split('-').reverse()[0]);
        let hora_inicio = props.dayHours.filter(hour => hour == compromisso.horario_inicio);

        plannerData.value[dia][hora_inicio] = compromisso;
        // console.log(plannerData.value)
    }
}

syncPlanner();

const showAddFormModal = ref(false);
const formAddCompromisso = useForm({
    titulo: '',
    data_inicio: '',
    horario_inicio: '',
    horario_termino: '',
    cor: '#2563eb',
    recorrencia: '0',
    processing: false,
});

const horariosTermino = ref(props.dayHours);

const openFormCompromisso = (hour, day) => {
    // Se o dia anterior for maior que o selecionado, então o mês é o mês anterior
    let month = dayjs().month() + 1;
    let selected_day_number = Number(props.weekDays[day]);
    let day_after_selected = props.weekDays[selected_day_number + 1];

    if(day_after_selected == undefined && selected_day_number + 1 >= 32){
        day_after_selected = 1;
    } else if(day_after_selected == undefined && selected_day_number + 1 <= 31){
        day_after_selected = Number(selected_day_number) + 1;
    } else {
        day_after_selected = Number(day_after_selected);
    }

    if(day_after_selected < selected_day_number){
        month -= 1;
    }

    month = month < 10 ? '0' + month : month;
    formAddCompromisso.data_inicio = props.weekDays[day] + '/' + month + '/' + currentYear;

    const hourIndex = Object.values(props.dayHours).indexOf(hour);
    formAddCompromisso.horario_inicio = hourIndex;

    showAddFormModal.value = true;
}

const closeFormAddCompromisso = () => {
    showAddFormModal.value = false;
    formAddCompromisso.reset();
    formAddCompromisso.errors = {};
};

const submitCompromisso = () => {
    axios.post(route('api.add.compromisso'), {
        titulo: formAddCompromisso.titulo,
        data_inicio: formAddCompromisso.data_inicio,
        horario_inicio: formAddCompromisso.horario_inicio,
        horario_termino: formAddCompromisso.horario_termino,
        cor: formAddCompromisso.cor,
        recorrencia: formAddCompromisso.recorrencia,
    }).then(response => {
        if(response.data.status == 'success') {
            closeFormAddCompromisso();

            axios.get(route('api.get.compromisso', response.data.codigo_compromisso)).then(response => {
                Object.values(response.data.compromissos).forEach((compromisso) => {
                    // Adicionar à lista dos compromissosPai
                    compromissosPai.value[compromissosPai.value.length] = compromisso;

                    // Atualizar a lista de extensoes
                    let compromisso_copy = JSON.parse(JSON.stringify(compromisso));
                    let computed_compromisso_adicionado = computeCompromisso(compromisso_copy);
                    for(let i = 0; i < Object.keys(computed_compromisso_adicionado).length; i++){
                        extensoes[extensoes.length] = computed_compromisso_adicionado[i];
                    }
                });
                syncPlanner();
            });
        } else {
            formAddCompromisso.errors = response.data.errors;
        }
    })
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }
    return error
}

// Evento de atualização de compromissos
async function handleCompromissoUpdated(codigo_compromisso){
    // Pegar os compromissos atualizados
    let compromissos_atualizados = await axios.get(route('api.get.compromisso', codigo_compromisso)).then(response => {
        if(response.data.status == 'success'){
            return response.data.compromissos;
        }
    });

    let compromisso_pai = compromissos_atualizados[0];
    let old_compromisso = compromissosPai.value.find((compPai) => compPai.codigo == compromisso_pai.codigo);

    // Remover o compromissoPai antigo
    compromissosPai.value = compromissosPai.value.filter((comp) => comp.codigo != old_compromisso.codigo);

    // Remover as extensões antigas
    extensoes = extensoes.filter((extensao) => extensao.codigo != old_compromisso.codigo);

    Object.values(compromissos_atualizados).forEach((compromisso) => {
        compromissosPai.value[compromissosPai.value.length] = compromisso;

        // Copiar o compromisso para manipulação
        let compromisso_atualizado_copy = JSON.parse(JSON.stringify(compromisso));
        let computed_compromisso_atualizado = computeCompromisso(compromisso_atualizado_copy);
        Object.values(computed_compromisso_atualizado).forEach((comp_compromisso_att) => {
            extensoes[extensoes.length] = comp_compromisso_att;
        });

        syncPlanner();
    });
}

// Evento de exclusão de compromissos
async function handleCompromissoDeleted(codigo_compromisso){
    // Remover o compromissoPai antigo
    compromissosPai.value = compromissosPai.value.filter((comp) => comp.codigo != codigo_compromisso);

    // Remover as extensões antigas
    extensoes = extensoes.filter((extensao) => extensao.codigo != codigo_compromisso);

    syncPlanner();
}
</script>

<template>
    <div class="w-full space-y-4 bg-white rounded-2xl shadow-md p-3">
        <!-- Modal Add Compromisso -->
        <Modal :show="showAddFormModal" @close="showAddFormModal=false">
            <div class="w-full p-4 bg-white rounded-2xl space-y-4">
                <p class="w-full font-bold">Adicionar Compromisso</p>
                <form @submit.prevent="submitCompromisso" class="space-y-4">
                    <!-- Título do Compromisso -->
                    <div>
                        <InputLabel for="titulo" value="Dê um título ao compromisso" />
                        <TextInput
                            id="titulo"
                            v-model="formAddCompromisso.titulo"
                            type="text"
                            class="mt-1 block w-full"
                            required
                            autofocus
                        />
                        <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.titulo)" />
                    </div>

                    <!-- Data de Início -->
                    <div>
                        <InputLabel for="data_inicio" value="Data de Início" />
                        <TextInput
                            id="data_inicio"
                            v-model="formAddCompromisso.data_inicio"
                            type="text"
                            class="mt-1 block w-full"
                            v-mask-date.br
                            required
                        />
                        <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.data_inicio)" />
                    </div>

                    <!-- Horário de Início & Término -->
                    <div class="w-full grid grid-cols-2 gap-2">
                        <div>
                            <InputLabel for="horario_inicio" value="Horário de Início" />
                            <select v-model="formAddCompromisso.horario_inicio" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option v-for="(hour, index) in dayHours" :key="hour" :value="index">
                                    {{ hour }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.horario_inicio)" />
                        </div>

                        <div>
                            <InputLabel for="horario_termino" value="Horário de Término" />
                            <select v-model="formAddCompromisso.horario_termino" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option v-for="(hour, index) in horariosTermino" :key="hour" :value="index">
                                    {{ hour }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.horario_termino)" />
                        </div>
                    </div>

                    <!-- Recorrência & Cor do Compromisso -->
                    <div class="w-full grid grid-cols-2 gap-2">
                        <div>
                            <InputLabel for="recorrencia" value="Qual a recorrência?" />
                            <select v-model="formAddCompromisso.recorrencia" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option value="0">Apenas nessa data</option>
                                <option value="1">Todos os dias úteis</option>
                                <option value="2">Toda semana</option>
                                <option value="3">Todo mês</option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.recorrencia)" />
                        </div>
                        <div>
                            <InputLabel for="cor_compromisso" value="Escolha uma cor" />
                            <input type="color" v-model="formAddCompromisso.cor"
                                class="w-full p-1 px-2 h-10 bg-gray-200 border-none cursor-pointer rounded-xl disabled:opacity-50 disabled:pointer-events-none">
                            <InputError class="mt-2" :message="errorFormat(formAddCompromisso.errors.cor)" />
                        </div>
                    </div>

                    <div class="w-full flex justify-end space-x-2">
                        <button class="p-3 bg-gray-200 text-sm hover:bg-gray-300 rounded-xl transition duration-300" @click="closeFormAddCompromisso">
                            <p>Cancelar Alterações</p>
                        </button>
                        <AuraRegularButton type="submit" :class="{ 'opacity-25': formAddCompromisso.processing }" :disabled="formAddCompromisso.processing">
                            <p>Adicionar Compromisso</p>
                        </AuraRegularButton>
                    </div>
                </form>
            </div>
        </Modal>

        <!-- Planner -->
        <table class="w-full table-fixed">
            <thead>
                <tr>
                    <th></th>
                    <th class="text-xs sm text-center text-gray-500 p-3" v-for="(day, index) in days" :key="day"
                        :class="{'text-indigo-500 font-bold': dayjs().date() == weekDays[index], 'text-gray-500 font-light': dayjs().date() != weekDays[index]}">
                        <p>{{ day }}</p>
                        <p>{{ weekDays[index] }}</p>
                    </th>
                </tr>
            </thead>
            <tbody>
                <!-- Linhas - Horários -->
                <tr v-for="hour in dayHours" :key="hour">
                    <td class="text-xs text-start sm:text-sm sm:text-center text-gray-500">{{ hour }}</td>

                    <!-- Horários - Dias da Semana -->
                    <td v-for="(data, weekDay) in plannerData" :key="data">

                        <!-- Compromissos -->
                        <div v-if="Object.values(data[hour]).length > 0">
                            <Compromisso
                                :compromisso="data[hour]"
                                :compromissoPai="compromissosPai.find((compromisso) => compromisso.id == data[hour].id)"
                                :dayHours="dayHours"
                                @updated="handleCompromissoUpdated"
                                @deleted="handleCompromissoDeleted"/>
                        </div>

                        <!-- Horário Livre -->
                        <div v-else
                            class="w-full rounded-md hover:bg-gray-200 cursor-pointer transition duration-300 h-12"
                            @click="openFormCompromisso(hour, weekDay)">
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

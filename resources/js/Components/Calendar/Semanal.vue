<script setup>
import dayjs from 'dayjs';
import Modal from '@/Components/Modal.vue';
import { ref, watch } from 'vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';
import { useForm } from '@inertiajs/vue3';

const semanaEmits = defineEmits(['added']);

const props = defineProps({
    compromissos: Object,
    weekDays: Array,
    days: Array,
    dayHours: Array,
});

const currentYear = dayjs().year()
const currentMonth = Number(dayjs().month() + 1) < 10 ? '0' + Number(dayjs().month() + 1) : Number(dayjs().month());
const currentDay = Number(dayjs().date()) < 10 ? '0' + Number(dayjs().date()) : Number(dayjs().date());

var loaded_compromissos = props.compromissos;

const showAddFormModal = ref(false);
const formCompromisso = useForm({
    titulo: '',
    data_inicio: '',
    data_termino: '',
    horario_inicio: '',
    horario_termino: '',
    cor: '#2563eb',
    recorrencia: '0',
    processing: false,
});

const openFormCompromisso = (hour, day) => {
    const dayIndex = Object.values(props.days).indexOf(day);
    formCompromisso.data_inicio = props.weekDays[dayIndex] + '/' + currentMonth + '/' + currentYear;
    formCompromisso.data_termino = props.weekDays[dayIndex] + '/' + currentMonth + '/' + currentYear;

    const hourIndex = Object.values(props.dayHours).indexOf(hour);
    formCompromisso.horario_inicio = hourIndex;

    showAddFormModal.value = true;
}

const submitCompromisso = () => {
    axios.post(route('api.add.compromisso'), {
        titulo: formCompromisso.titulo,
        data_inicio: formCompromisso.data_inicio,
        data_termino: formCompromisso.data_termino,
        horario_inicio: formCompromisso.horario_inicio,
        horario_termino: (formCompromisso.horario_termino + formCompromisso.horario_inicio + 1),
        cor: formCompromisso.cor,
        recorrencia: formCompromisso.recorrencia,
    }).then(response => {
        if(response.data.status == 'success') {
            showAddFormModal.value = false;
            formCompromisso.reset();

            // Atualizar a lista de loaded_compromissos
            semanaEmits('added', response.data.compromisso_adicionado);
        } else {
            formCompromisso.errors = response.data.errors;
        }
    })
}

const openEditCompromisso = (compromisso_id) => {
    console.log(compromisso_id);
}

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

const horariosTermino = ref(props.dayHours);
watch(() => formCompromisso.horario_inicio, (value) => {
    horariosTermino.value = props.dayHours.slice(value + 1, props.dayHours.length);
});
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
                            v-model="formCompromisso.titulo"
                            type="text"
                            class="mt-1 block w-full"
                            required
                            autofocus
                        />
                        <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.titulo)" />
                    </div>

                    <!-- Data de Início & Término -->
                    <div class="w-full grid grid-cols-2 gap-2">
                        <div>
                            <InputLabel for="data_inicio" value="Data de Início" />
                            <TextInput
                                id="data_inicio"
                                v-model="formCompromisso.data_inicio"
                                type="text"
                                class="mt-1 block w-full"
                                v-mask-date.br
                                required
                            />
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.data_inicio)" />
                        </div>

                        <div>
                            <InputLabel for="data_termino" value="Data de Término" />
                            <TextInput
                                id="data_termino"
                                v-model="formCompromisso.data_termino"
                                type="text"
                                class="mt-1 block w-full"
                                v-mask-date.br
                                required
                            />
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.data_termino)" />
                        </div>
                    </div>

                    <!-- Horário de Início & Término -->
                    <div class="w-full grid grid-cols-2 gap-2">
                        <div>
                            <InputLabel for="horario_inicio" value="Horário de Início" />
                            <select v-model="formCompromisso.horario_inicio" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option v-for="(hour, index) in dayHours" :key="hour" :value="index">
                                    {{ hour }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.horario_inicio)" />
                        </div>

                        <div>
                            <InputLabel for="horario_termino" value="Horário de Término" />
                            <select v-model="formCompromisso.horario_termino" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option v-for="(hour, index) in horariosTermino" :key="hour" :value="index">
                                    {{ hour }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.horario_termino)" />
                        </div>
                    </div>

                    <!-- Recorrência & Cor do Compromisso -->
                    <div class="w-full grid grid-cols-2 gap-2">
                        <div>
                            <InputLabel for="recorrencia" value="Qual a recorrência?" />
                            <select v-model="formCompromisso.recorrencia" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                                <option value="0">Apenas hoje</option>
                                <option value="1">Todos os dias</option>
                                <option value="2">Toda semana</option>
                                <option value="3">Todo mês</option>
                            </select>
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.recorrencia)" />
                        </div>
                        <div>
                            <InputLabel for="cor_compromisso" value="Escolha uma cor" />
                            <input type="color" v-model="formCompromisso.cor"
                                class="w-full p-1 px-2 h-10 bg-gray-200 border-none cursor-pointer rounded-xl disabled:opacity-50 disabled:pointer-events-none">
                            <InputError class="mt-2" :message="errorFormat(formCompromisso.errors.cor)" />
                        </div>
                    </div>

                    <div class="w-full flex justify-end space-x-2">
                        <AuraRegularButton type="submit" :class="{ 'opacity-25': formCompromisso.processing }" :disabled="formCompromisso.processing">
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
                <tr v-for="hour in dayHours" :key="hour">
                    <td class="text-xs text-start sm:text-sm sm:text-center text-gray-500">{{ hour }}</td>

                    <td v-for="(day, index) in days" :key="day" class="rounded-md hover:bg-gray-300 cursor-pointer transition duration-300 h-12" @click="openFormCompromisso(hour, day)">
                        <!-- <button class="w-full p-1 rounded-md hover:bg-gray-300 cursor-pointer transition duration-300 h-12" @click="openFormCompromisso(hour, day)"></button> -->
                        <div v-for="compromisso in loaded_compromissos" :key="compromisso">
                            <button v-if="compromisso.dia_compromisso === weekDays[index] && compromisso.horario_inicio == hour"
                            @click="openEditCompromisso(compromisso.id)"
                            class="w-full text-center text-xs sm:text-sm text-white p-3 rounded-md shadow-md hover:bg-aura transition duration-300"
                            :style="'background-color: ' + compromisso.cor">
                                <p>{{ compromisso.titulo }}</p>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>


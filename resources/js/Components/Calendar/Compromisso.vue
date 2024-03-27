<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    compromisso: Object,
    dayHours: Array,
});

const compromissoEmits = defineEmits(['updated']);

var comp = props.compromisso;
const showEditFormModal = ref(false);

const formEditCompromisso = useForm({
    titulo: props.compromisso.titulo,
    data_inicio: props.compromisso.data_inicio,
    data_termino: props.compromisso.data_termino,
    horario_inicio: props.compromisso.horario_inicio,
    horario_termino: props.compromisso.horario_termino,
    cor: props.compromisso.cor,
    recorrencia: props.compromisso.recorrencia,
    processing: false,
});

const openFormEditCompromisso = (compromisso_id) => {
    // formEditCompromisso.data_inicio = props.compromisso.data_inicio.split('-').reverse().join('/')
    // formEditCompromisso.data_termino = props.compromisso.data_termino.split('-').reverse().join('/')

    // const hourIndexInicio = Object.values(props.dayHours).indexOf(props.compromisso.horario_inicio);
    // formEditCompromisso.horario_inicio = hourIndexInicio;

    // const hourIndexTermino = Object.values(props.dayHours).indexOf(props.compromisso.horario_termino);
    // formEditCompromisso.horario_termino = (hourIndexTermino - hourIndexInicio - 1);

    // showEditFormModal.value = true;
    console.log(comp)
};

const closeFormEditCompromisso = () => {
    showEditFormModal.value = false;
    formEditCompromisso.reset();
    formEditCompromisso.errors = {};
};

const updateCompromisso = () => {
    formEditCompromisso.processing = true;

    axios.put(route('api.update.compromisso', props.compromisso.id), {
        titulo: formEditCompromisso.titulo,
        data_inicio: formEditCompromisso.data_inicio,
        data_termino: formEditCompromisso.data_termino,
        horario_inicio: formEditCompromisso.horario_inicio,
        horario_termino: (formEditCompromisso.horario_termino + formEditCompromisso.horario_inicio + 1),
        cor: formEditCompromisso.cor,
        recorrencia: formEditCompromisso.recorrencia,
    }).then(response => {
        if(response.data.status == 'success') {
            showEditFormModal.value = false;
            formEditCompromisso.reset();

            compromissoEmits('updated', response.data.compromisso_atualizado);
        } else {
            formEditCompromisso.errors = response.data.errors;
        }
    });

    formEditCompromisso.processing = false;
};

function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

const horariosTermino = ref(props.dayHours);
watch(() => formEditCompromisso.horario_inicio, (value) => {
    horariosTermino.value = props.dayHours.slice(value + 1, props.dayHours.length);
});
</script>

<template>
    <!-- Modal Edit Compromisso -->
    <Modal :show="showEditFormModal" @close="showEditFormModal=false">
        <div class="w-full p-4 bg-white rounded-2xl space-y-4">
            <p class="w-full font-bold">Editar Compromisso</p>
            <form @submit.prevent="updateCompromisso" class="space-y-4">
                <!-- Título do Compromisso -->
                <div>
                    <InputLabel for="titulo" value="Dê um título ao compromisso" />
                    <TextInput
                        id="titulo"
                        v-model="formEditCompromisso.titulo"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                    />
                    <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.titulo)" />
                </div>

                <!-- Data de Início & Término -->
                <div class="w-full grid grid-cols-2 gap-2">
                    <div>
                        <InputLabel for="data_inicio" value="Data de Início" />
                        <TextInput
                            id="data_inicio"
                            v-model="formEditCompromisso.data_inicio"
                            type="text"
                            class="mt-1 block w-full"
                            v-mask-date.br
                            required
                        />
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.data_inicio)" />
                    </div>

                    <div>
                        <InputLabel for="data_termino" value="Data de Término" />
                        <TextInput
                            id="data_termino"
                            v-model="formEditCompromisso.data_termino"
                            type="text"
                            class="mt-1 block w-full"
                            v-mask-date.br
                            required
                        />
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.data_termino)" />
                    </div>
                </div>

                <!-- Horário de Início & Término -->
                <div class="w-full grid grid-cols-2 gap-2">
                    <div>
                        <InputLabel for="horario_inicio" value="Horário de Início" />
                        <select v-model="formEditCompromisso.horario_inicio" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                            <option v-for="(hour, index) in dayHours" :key="hour" :value="index">
                                {{ hour }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.horario_inicio)" />
                    </div>

                    <div>
                        <InputLabel for="horario_termino" value="Horário de Término" />
                        <select v-model="formEditCompromisso.horario_termino" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                            <option v-for="(hour, index) in horariosTermino" :key="hour" :value="index">
                                {{ hour }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.horario_termino)" />
                    </div>
                </div>

                <!-- Recorrência & Cor do Compromisso -->
                <div class="w-full grid grid-cols-2 gap-2">
                    <div>
                        <InputLabel for="recorrencia" value="Qual a recorrência?" />
                        <select v-model="formEditCompromisso.recorrencia" class="w-full rounded-xl bg-gray-200 border-none cursor-pointer" required>
                            <option value="0">Apenas hoje</option>
                            <option value="1">Todos os dias</option>
                            <option value="2">Toda semana</option>
                            <option value="3">Todo mês</option>
                        </select>
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.recorrencia)" />
                    </div>
                    <div>
                        <InputLabel for="cor_compromisso" value="Escolha uma cor" />
                        <input type="color" v-model="formEditCompromisso.cor"
                            class="w-full p-1 px-2 h-10 bg-gray-200 border-none cursor-pointer rounded-xl disabled:opacity-50 disabled:pointer-events-none">
                        <InputError class="mt-2" :message="errorFormat(formEditCompromisso.errors.cor)" />
                    </div>
                </div>

                <div class="w-full flex justify-end space-x-2">
                    <button class="p-3 bg-gray-200 text-sm hover:bg-gray-300 rounded-xl transition duration-300" @click="closeFormEditCompromisso">
                        <p>Cancelar Alterações</p>
                    </button>
                    <AuraRegularButton type="submit" :class="{ 'opacity-25': formEditCompromisso.processing }" :disabled="formEditCompromisso.processing">
                        <p>Editar Compromisso</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>
    </Modal>

    <button @click="openFormEditCompromisso(comp.id)"
        class="w-full text-center text-xs sm:text-sm text-white p-3 rounded-md shadow-md hover:opacity-50 transition duration-300"
        :style="'background-color: ' + comp.cor">
            <p>{{ comp.titulo }}</p>
    </button>
</template>

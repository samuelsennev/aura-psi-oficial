<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';
import DangerButton from '@/Components/DangerButton.vue';

const props = defineProps({
    compromisso: Object,
    compromissoPai: Object,
    dayHours: Array,
});

const compromissoEmits = defineEmits(['updated', 'deleted']);

const showEditFormModal = ref(false);
const openFormCompromisso = () => {
    showEditFormModal.value = true;
};

var compPai = ref(props.compromissoPai);
const formEditCompromisso = useForm({
    titulo: compPai.value.titulo,
    data_inicio: compPai.value.data_inicio.split('-').reverse().join('/'),
    horario_inicio: compPai.value.horario_inicio,
    horario_termino: compPai.value.horario_termino,
    cor: compPai.value.cor,
    recorrencia: compPai.value.recorrencia,
    processing: false,
});

const closeFormEditCompromisso = () => {
    showEditFormModal.value = false;
    formEditCompromisso.errors = {};
    formEditCompromisso.reset();
};

const updateCompromisso = () => {
    formEditCompromisso.processing = true;

    axios.put(route('api.update.compromisso', props.compromisso.codigo), {
        titulo: formEditCompromisso.titulo,
        data_inicio: formEditCompromisso.data_inicio,
        horario_inicio: formEditCompromisso.horario_inicio,
        horario_termino: formEditCompromisso.horario_termino,
        cor: formEditCompromisso.cor,
        recorrencia: formEditCompromisso.recorrencia,
    }).then(response => {
        if(response.data.status == 'error') {
            formEditCompromisso.errors = response.data.errors;
            formEditCompromisso.processing = false;
        } else {
            compromissoEmits('updated', props.compromisso.codigo);
            closeFormEditCompromisso();
        }
    });
};

const showDeleteModal = ref(false);
const openDeleteCompromissoModal = () => {
    showDeleteModal.value = true;
};

const deleteCompromisso = () => {
    axios.delete(route('api.delete.compromisso', props.compromisso.codigo)).then(response => {
        if(response.data.status == 'success') {
            showDeleteModal.value = false;
            closeFormEditCompromisso();
            compromissoEmits('deleted', props.compromisso.codigo);
        }
    });
    console.log('delete compromisso')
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

                <!-- Data de Início -->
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
                            <option v-for="(hour, index) in dayHours" :key="hour" :value="index">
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
                            <option value="0">Apenas nessa data</option>
                            <option value="1">Todos os dias úteis</option>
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
                        <p>Cancelar</p>
                    </button>
                    <AuraRegularButton type="submit" :class="{ 'opacity-25': formEditCompromisso.processing }" :disabled="formEditCompromisso.processing">
                        <p>Editar</p>
                    </AuraRegularButton>
                </div>
            </form>
            <div class="w-full flex justify-start space-x-2 border-t">
                <DangerButton @click="openDeleteCompromissoModal" class="mt-4">
                    <p>Excluir</p>
                </DangerButton>
            </div>
        </div>
    </Modal>

    <!-- Modal Edit Compromisso -->
    <Modal :show="showDeleteModal" @close="showDeleteModal=false">
        <div class="w-full p-4 bg-white rounded-2xl space-y-4">
            <p class="w-full font-bold">Excluir Compromisso</p>
            <p class="w-full text-gray-500">
                Você tem certeza que deseja excluir o compromisso <span class="font-bold">{{ compromisso.titulo }}</span>? Essa ação não poderá ser desfeita.
            </p>
            <div class="w-full flex justify-end space-x-2 border-t">
                <button class="p-3 bg-gray-200 text-sm hover:bg-gray-300 rounded-xl transition duration-300 mt-4" @click="showDeleteModal=false">
                    <p>Cancelar</p>
                </button>
                <DangerButton @click="deleteCompromisso" class="mt-4">
                    <p>Sim, Excluir</p>
                </DangerButton>
            </div>
        </div>
    </Modal>
    <button @click="openFormCompromisso"
        class="w-full text-center text-xs sm:text-sm text-white p-3 rounded-md shadow-md hover:opacity-50 transition duration-300"
        :style="'background-color: ' + compromisso.cor">
            <p>{{ compromisso.titulo }}</p>
    </button>
</template>

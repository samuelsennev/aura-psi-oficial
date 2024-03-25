<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    compromisso: Object,
});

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
    console.log(compromisso_id);
    // showAddFormModal.value = true;
};

const updateCompromisso = () => {
    // axios.post(route('api.update.compromisso'), {
    //     titulo: formEditCompromisso.titulo,
    //     data_inicio: formEditCompromisso.data_inicio,
    //     data_termino: formEditCompromisso.data_termino,
    //     horario_inicio: formEditCompromisso.horario_inicio,
    //     horario_termino: (formEditCompromisso.horario_termino + formEditCompromisso.horario_inicio + 1),
    //     cor: formEditCompromisso.cor,
    //     recorrencia: formEditCompromisso.recorrencia,
    // }).then(response => {
    //     if(response.data.status == 'success') {
    //         showAddFormModal.value = false;
    //         formEditCompromisso.reset();

    //         // Atualizar a lista de loaded_compromissos
    //         semanaEmits('added', response.data.compromisso_adicionado);
    //     } else {
    //         formEditCompromisso.errors = response.data.errors;
    //     }
    // })
};
</script>

<template>
    <!-- Modal Edit Compromisso -->
    <Modal :show="showEditFormModal" @close="showEditFormModal=false">
        <div class="w-full p-4 bg-white rounded-2xl space-y-4">
            <p class="w-full font-bold">Adicionar Compromisso</p>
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
                    <AuraRegularButton type="submit" :class="{ 'opacity-25': formEditCompromisso.processing }" :disabled="formEditCompromisso.processing">
                        <p>Adicionar Compromisso</p>
                    </AuraRegularButton>
                </div>
            </form>
        </div>
    </Modal>

    <button @click="openFormEditCompromisso(compromisso.id)"
        class="w-full text-center text-xs sm:text-sm text-white p-3 rounded-md shadow-md hover:bg-aura transition duration-300"
        :style="'background-color: ' + compromisso.cor">
            <p>{{ compromisso.titulo }}</p>
    </button>
</template>

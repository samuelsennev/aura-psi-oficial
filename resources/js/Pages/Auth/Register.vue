<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticationCard from '@/Components/AuthenticationCard.vue';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import Checkbox from '@/Components/Checkbox.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const form = useForm({
    nome: '',
    nascimento: '',
    email: '',
    cpf: '',
    crp: '',
    telefone: '',
    cidade: '',
    estado: '',
    password: '',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('senha', 'confirmar_senha'),
    });
};
</script>

<template>
    <Head title="Register" />

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo />
        </template>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="nome" value="Nome" />
                <TextInput
                    id="nome"
                    v-model="form.nome"
                    type="text"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="nome"
                />
                <InputError class="mt-2" :message="form.errors.nome" />
            </div>

            <div class="mt-4">
                <InputLabel for="nascimento" value="Data de Nascimento" />
                <TextInput
                    id="nascimento"
                    v-model="form.nascimento"
                    v-mask-date.br
                    type="text"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="nascimento"
                />
                <InputError class="mt-2" :message="form.errors.nascimento" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="mt-1 block w-full"
                    required
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="cpf" value="CPF" />
                <TextInput
                    id="cpf"
                    v-model="form.cpf"
                    v-mask-cpf
                    type="text"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="cpf"
                />
                <InputError class="mt-2" :message="form.errors.cpf" />
            </div>

            <div class="mt-4">
                <InputLabel for="crp" value="CRP (Somente os números)" />
                <TextInput
                    id="crp"
                    v-model="form.crp"
                    type="text"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    maxlength="7"
                    autocomplete="crp"
                />
                <InputError class="mt-2" :message="form.errors.crp" />
            </div>

            <div class="mt-4">
                <InputLabel for="telefone" value="Telefone/Celular" />
                <TextInput
                    id="telefone"
                    v-model="form.telefone"
                    v-mask-phone.br
                    type="text"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="telefone"
                />
                <InputError class="mt-2" :message="form.errors.telefone" />
            </div>

            <div class="w-full flex flex-row items-center mt-4 space-x-3">
                <div>
                    <InputLabel for="cidade" value="Cidade" />
                    <TextInput
                        id="cidade"
                        v-model="form.cidade"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                        autocomplete="cidade"
                    />
                    <InputError class="mt-2" :message="form.errors.cidade" />
                </div>
                <div>
                    <InputLabel for="estado" value="Estado" />
                    <TextInput
                        id="estado"
                        v-model="form.estado"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                        autocomplete="estado"
                    />
                    <InputError class="mt-2" :message="form.errors.estado" />
                </div>
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Senha" />
                <TextInput
                    id="password"
                    v-model="form.password"
                    type="password"
                    class="mt-1 block w-full"
                    required
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- <div class="mt-4">
                <InputLabel for="confirm_password" value="Confirmar Senha" />
                <TextInput
                    id="confirm_password"
                    v-model="form.confirm_password"
                    type="password"
                    class="mt-1 block w-full"
                    required
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.confirm_password" />
            </div> -->

            <!-- <div v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature" class="mt-4">
                <InputLabel for="terms">
                    <div class="flex items-center">
                        <Checkbox id="terms" v-model:checked="form.terms" name="terms" required />

                        <div class="ms-2">
                            I agree to the <a target="_blank" :href="route('terms.show')" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Terms of Service</a> and <a target="_blank" :href="route('policy.show')" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Privacy Policy</a>
                        </div>
                    </div>
                    <InputError class="mt-2" :message="form.errors.terms" />
                </InputLabel>
            </div> -->

            <div class="flex items-center justify-end mt-4">
                <Link :href="route('login')" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-none focus:ring-offset-none focus:ring-transparent">
                    Já tem conta?
                </Link>

                <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Cadastrar
                </AuraRegularButton>
            </div>
        </form>
    </AuthenticationCard>
</template>

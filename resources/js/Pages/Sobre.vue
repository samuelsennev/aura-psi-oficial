<script setup>
import { onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import ScrollMagic from 'scrollmagic';
import { ScrollMagicPluginGsap } from 'scrollmagic-plugins';
import { gsap } from 'gsap';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import axios from 'axios';

// Registrar plugins
ScrollMagicPluginGsap(ScrollMagic, gsap);

const form = useForm({
    nome: '',
    phone: '',
});

const submit = () => {
    axios.post(route('api.lista-de-espera.entrar'), {
        nome: form.nome,
        phone: form.phone,
    }).then(response => {
        if(response.data.success) {
            form.reset();
            form.successMessage = response.data.success;
        }
    }).catch(error => {
        console.log(error);
    });
};

onMounted(() => {
    const controller = new ScrollMagic.Controller();

    const intro = document.querySelector('.intro');
    const introText = document.querySelector('.intro-text');

    //INTRO
    const introTween = gsap.to(intro, { opacity: 0, duration: 1, overwrite: true });
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: intro,
        triggerHook: 0
    })
    .setPin(intro)
    .setTween(introTween)
    .addTo(controller);

    //INTRO - Text Animation
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: intro,
        triggerHook: 0
    })
    .setTween(introText, { y: '-50%', opacity: 0, duration: 1, overwrite: true })
    .addTo(controller);

    //SUBTITLE
    const subtitle = document.querySelector('.subtitle');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: subtitle,
        triggerHook: 0
    })
    .setPin(subtitle)
    .addTo(controller);

    //BE DIFFERENT
    const beDifferent = document.querySelector('.be-different');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: beDifferent,
        triggerHook: 0
    })
    .setPin(beDifferent)
    .addTo(controller);


    // BE DIFFERENT - Text Animation (on scroll down, text scales up)
    const textBeDifferent = document.querySelector('.text-be-different');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: beDifferent,
        triggerHook: 0
    })
    .setTween(textBeDifferent, { scale: 1.7, duration: 0.5, overwrite: true })
    .addTo(controller);

    // ONLY 3 THINGS
    const only3Things = document.querySelector('.only-3-things');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: only3Things,
        triggerHook: 0
    })
    .setPin(only3Things)
    .addTo(controller);

    // ONLY 3 THINGS - Slide text left on scroll down
    const only3ThingsText = document.querySelector('.only-3-things-text');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: only3Things,
        triggerHook: 0
    })
    .setTween(only3ThingsText, { opacity: 0, duration: 5, overwrite: true })
    .addTo(controller);

    // COISA 1
    const thing1 = document.querySelector('.thing-1');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing1,
        triggerHook: 0
    })
    .setPin(thing1)
    .addTo(controller);

    // COISA 1 - Fade out on scroll down
    const thing1Text = document.querySelector('.thing-1-text');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: thing1,
        triggerHook: 0
    })
    .setTween(thing1Text, { opacity: 0, duration: 5, overwrite: true })
    .addTo(controller);

    // NB SCREEN 1
    const nbScreen1 = document.querySelector('.nb-screen-1');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: nbScreen1,
        triggerHook: 0
    })
    .setPin(nbScreen1)
    .addTo(controller);

    // NB SCREEN 1 - Fade out on scroll down
    const nbScreen1Img = document.querySelector('#nb_screen_1');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: nbScreen1,
        triggerHook: 0
    })
    .setTween(nbScreen1Img, { opacity: 0, duration: 5, overwrite: true })
    .addTo(controller);

    // COISA 2 - Fade out on scroll down
    const thing2 = document.querySelector('.thing-2');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing2,
        triggerHook: 0
    })
    .setPin(thing2)
    .addTo(controller);

    // COISA 2 - Fade out on scroll down
    const thing2Text = document.querySelector('.thing-2-text');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: thing2,
        triggerHook: 0
    })
    .setTween(thing2Text, { opacity: 1, duration: 5, overwrite: true })
    .addTo(controller);

    // NB SCREEN 2
    const nbScreen2 = document.querySelector('.nb-screen-2');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: nbScreen2,
        triggerHook: 0
    })
    .setPin(nbScreen2)
    .addTo(controller);

    // NB SCREEN 2 - Fade in on scroll down
    const nbScreen2Img = document.querySelector('#nb_screen_2');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: nbScreen2,
        triggerHook: 0
    })
    .setTween(nbScreen2Img, { opacity: 1, duration: 5, overwrite: true })
    .addTo(controller);

    // COISA 3
    const thing3 = document.querySelector('.thing-3');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing3,
        triggerHook: 0
    })
    .setPin(thing3)
    .addTo(controller);

    // COISA 3 - Fade out on scroll down but keep the span visible
    const thing3Text = document.querySelector('.thing-3-text');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: thing3,
        triggerHook: 0
    })
    .setTween(thing3Text, { opacity: 0, duration: 5, overwrite: true })
    .addTo(controller);

});
</script>

<template>
    <Head title="Sobre" />

    <div class="mx-3">
        <!-- Intro -->
        <div class="intro h-screen bg-white flex items-center justify-center static">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="intro-text text-2xl md:text-5xl md:text-6xl text-gray-900">
                        Anotar é coisa do <span class="text-aura">passado.</span>
                    </h1>
                </div>
            </div>
        </div>

        <!-- Subtitle -->
        <div class="subtitle h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <p class="text-lg sm:text-2xl text-gray-500">
                        Sabia que é possível acessar tudo o que foi dito durante a sessão com o seu paciente sem fazer qualquer anotação?
                        Isso não é sobre memória, <span class="text-gray-700 underline underline-offset-4">é sobre ser eficiente.</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Be different -->
        <div class="be-different h-screen bg-white flex items-center justify-center static">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <p class="text-be-different text-xl sm:text-3xl text-aura">
                        É sobre ser diferente.
                    </p>
                </div>
            </div>
        </div>

        <!-- APENAS 3 COISAS -->
        <div class="only-3-things h-screen bg-white flex items-center justify-center static">
            <div class="w-full mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="only-3-things-text text-2xl md:text-5xl text-gray-900">
                        É sobre
                    </h1>
                </div>
            </div>
        </div>

        <!-- COISA 1 -->
        <div class="thing-1 h-screen bg-white flex items-center justify-center static overflow-x-hidden">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-1-text text-2xl md:text-3xl text-gray-900">
                        Não fazer anotações e mesmo assim ter tudo em mãos.
                    </h1>
                </div>
            </div>
        </div>

        <!-- NB SCREEN 1 -->
        <div class="nb-screen-1 h-screen bg-white flex items-center justify-center static overflow-x-hidden">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                <img src="../../../public/images/notebook_screen.png" class="w-200 h-auto" id="nb_screen_1">
            </div>
        </div>

        <!-- COISA 2 -->
        <div class="thing-2 h-screen bg-white flex items-center justify-center static">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-2-text opacity-0 text-2xl md:text-3xl text-gray-900">
                        É sobre poder voltar em <span class="text-aura">qualquer</span> momento da sessão.
                    </h1>
                </div>
            </div>
        </div>

        <!-- NB SCREEN 2 -->
        <div class="nb-screen-2 h-screen bg-white flex items-center justify-center static overflow-x-hidden">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <img src="../../../public/images/notebook_screen_2.png" class="w-full h-auto" id="nb_screen_1">
            </div>
        </div>

        <!-- COISA 3 -->
        <div class="thing-3 h-screen bg-white flex items-center justify-center static">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-3-text text-2xl md:text-3xl text-gray-900">
                        É sobre ter <span class="span-seg-max text-aura">segurança máxima</span> de informações.
                    </h1>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="faq h-screen bg-white flex items-center justify-center static">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full space-y-4">
                    <h1 class="text-3xl text-center text-gray-900">FAQ</h1>
                    <div class="w-full border rounded-2xl p-3">
                        <p class="font-semibold">Quão seguros ficam os registros das sessões?</p>
                        <p class="text-gray-500">Estamos de acordo com a LGPD e o Código de Ética. Assim como te damos a possibilidade de fazer o download dos registros para o seu computador e excluí-los da plataforma.</p>
                    </div>
                    <div class="w-full border rounded-2xl p-3">
                        <p class="font-semibold">Vocês oferecem um termo de consentimento para o paciente assinar?</p>
                        <p class="text-gray-500">
                            Sim, oferecemos um termo de consentimento para o paciente assinar.
                            O termo pode ser enviado pelo e-mail e o paciente pode assinar digitalmente ou você pode fazer o download e imprimir para o paciente assinar presencialmente.
                        </p>
                    </div>
                    <div class="w-full border rounded-2xl p-3">
                        <p class="font-semibold">A Aura é uma Inteligência Artifical que substitui o(a) Psi?</p>
                        <p class="text-gray-500">
                            Não, a Aura é uma ferramenta que auxilia o terapeuta a ter mais eficiência e segurança durante as sessões e durante o processo terapêutico.
                        </p>
                    </div>
                    <div class="w-full border rounded-2xl p-3">
                        <p class="font-semibold">Como vocês garantem que os dados são seguros?</p>
                        <p class="text-gray-500">
                            Utilizamos criptografia de ponta a ponta e servidores seguros para garantir que os dados dos pacientes estejam seguros.
                            Assim como te damos a possibilidade de fazer o download dos registros para o seu computador e excluí-los da plataforma.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fique por dentro -->
        <div class="fique-por-dentro bg-white my-20">
            <div class="max-w-4xl bg-white rounded-2xl border mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="space-y-4 p-4">
                    <h1 class="text-3xl text-center text-gray-900">Entre na lista de espera!</h1>
                    <p v-if="form.successMessage" class="w-full text-center text-green-500">{{ form.successMessage }}</p>
                    <form @submit.prevent="submit" class="w-full">
                        <div class="w-full">
                            <InputLabel for="nome" value="Nome completo" />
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
                            <InputLabel for="telefone" value="Telefone/Celular" />
                            <TextInput
                                id="telefone"
                                v-model="form.phone"
                                v-mask-phone.br
                                type="text"
                                class="mt-1 block w-full"
                                required
                                placeholder="Somente os números e com DDD"
                                autocomplete="telefone"
                            />
                            <InputError class="mt-2" :message="form.errors.telefone" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <AuraRegularButton type="submit" class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Enviar
                            </AuraRegularButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

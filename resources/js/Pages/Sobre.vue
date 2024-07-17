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
    const introTween = gsap.to(intro, { opacity: 0, duration: 0.5, overwrite: true });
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
        duration: 100,
        triggerElement: intro,
        triggerHook: 0
    })
    .setTween(introText, { y: '-50%', opacity: 0, duration: 0.5, overwrite: true })
    .addTo(controller);

    // INTRO - EXPERIMENTE BUTTON (SLIDE LEFT ON SCROLL DOWN)
    const experimenteButton = document.querySelector('.experimente-button');
    new ScrollMagic.Scene({
        duration: 50,
        triggerElement: intro,
        triggerHook: 0
    })
    .setTween(experimenteButton, { opacity: 0, duration: 0, overwrite: true })
    .addTo(controller);

    // IMAGE INTRO - SCALE UP ON SCROLL DOWN
    const introImg = document.querySelector('.intro-img');
    new ScrollMagic.Scene({
        duration: 10000,
        triggerElement: intro,
        triggerHook: 0
    })
    .setTween(introImg, { scale: 1.65, duration: 0.5, overwrite: true })
    .addTo(controller);

    // IMAGINA LEMBRAR TUDO
    const imaginaLembrarTudo = document.querySelector('.imagina-lembrar-tudo');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: imaginaLembrarTudo,
        triggerHook: 0
    })
    .setPin(imaginaLembrarTudo)
    .addTo(controller);

    // Prazer, Aura
    const prazerAura = document.querySelector('.prazer-aura');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: prazerAura,
        triggerHook: 0
    })
    .setPin(prazerAura)
    .addTo(controller);

    // Prazer, Aura - Fades out on scroll down
    const prazerAuraText = document.querySelector('.prazer-aura-text');
    new ScrollMagic.Scene({
        duration: 500,
        triggerElement: prazerAura,
        triggerHook: 0
    })
    .setTween(prazerAuraText, { opacity: 0, duration: 0.5, overwrite: true })
    .addTo(controller);

    // ANALISES ASSERTIVAS
    const analisesAssertivas = document.querySelector('.analises-assertivas');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: analisesAssertivas,
        triggerHook: 0
    })
    .setPin(analisesAssertivas)
    .addTo(controller);

    // ANALISES ASSERTIVAS - Text Animation (on scroll down, text scales up)
    const textAnalisesAssertivas = document.querySelector('.analises-assertivas-text');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: analisesAssertivas,
        triggerHook: 0
    })
    .setTween(textAnalisesAssertivas, { scale: 1.5, duration: 0.5, overwrite: true })
    .addTo(controller);

    // CHARTS - ANSIEDADE SEMANAL
    const chartsAnsiedadeSemana = document.querySelector('.charts-ansiedade-semana');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: chartsAnsiedadeSemana,
        triggerHook: 0
    })
    .setPin(chartsAnsiedadeSemana)
    .addTo(controller);

    // CHARTS - ANSIEDADE SEMANAL - Fade in on scroll down
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: chartsAnsiedadeSemana,
        triggerHook: 0
    })
    .setTween(chartsAnsiedadeSemana, { opacity: 0, duration: 0.5, overwrite: true })
    .addTo(controller);

    // CHARTS - FELICIDADE X TRISTREZA
    const chartsFelicidadeXTristeza = document.querySelector('.charts-felicidade-x-tristeza');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: chartsFelicidadeXTristeza,
        triggerHook: 0
    })
    .setPin(chartsFelicidadeXTristeza)
    .addTo(controller);

    // CHARTS - FELICIDADE X TRISTREZA - Fade off on scroll down
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: chartsFelicidadeXTristeza,
        triggerHook: 0
    })
    .setTween(chartsFelicidadeXTristeza, { opacity: 1, duration: 0.5, overwrite: true })
    .addTo(controller);

    // E MUITOS OUTROS
    const eMuitosOutros = document.querySelector('.e-muitos-outros');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: eMuitosOutros,
        triggerHook: 0
    })
    .setPin(eMuitosOutros)
    .addTo(controller);

    // E MUITOS OUTROS - Fade off on scroll down
    const eMuitosOutrosText = document.querySelector('.e-muitos-outros-text');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: eMuitosOutros,
        triggerHook: 0
    })
    .setTween(eMuitosOutrosText, { opacity: 0, duration: 0.5, overwrite: true })
    .addTo(controller);

    // ISSO TUDO É SOBRE
    const issoTudoESobre = document.querySelector('.isso-tudo-e-sobre');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: issoTudoESobre,
        triggerHook: 0
    })
    .setPin(issoTudoESobre)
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

    // NB SCREEN 2
    const nbScreen2Img = document.querySelector('.nb-screen-2-img');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: nbScreen2Img,
        triggerHook: 0
    })
    .setPin(nbScreen2Img)
    .addTo(controller);

    // NB SCREEN 2 - Slide down on scroll down
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: nbScreen2Img,
        triggerHook: 0
    })
    .setTween(nbScreen2Img, { y: '50%', duration: 0.5, overwrite: true })
    .addTo(controller);

    // COISA 2
    const thing2 = document.querySelector('.thing-2');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing2,
        triggerHook: 0
    })
    .setPin(thing2)
    .addTo(controller);

    // COISA 2 - Show up on scroll down
    const thing2Text = document.querySelector('.thing-2-text');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing2,
        triggerHook: 0
    })
    .setTween(thing2Text, { opacity: 1, duration: 0.5, overwrite: true })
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

    // COISA 3 - Scale up on scroll down
    const thing3Text = document.querySelector('.thing-3-text');
    new ScrollMagic.Scene({
        duration: 1000,
        triggerElement: thing3,
        triggerHook: 0
    })
    .setTween(thing3Text, { scale: 1.5, duration: 0.5, overwrite: true })
    .addTo(controller);
});
</script>

<template>
    <Head title="Sobre" />

    <div class="bg-white overflow-x-hidden">
        <!-- Intro -->
        <div class="intro h-third-screen flex items-center justify-center static">
            <div class="max-w-7xl mx-auto space-y-40 pt-100">
                <div class="w-full flex items-center justify-between">
                    <ApplicationLogo class="w-15 h-15 mx-auto" />
                    <div class="w-full flex items-center justify-end border-l text-center">
                        <a href="https://wa.me/5541991969629?text=Olá,%20vim%20pelo%20site%20de%20vocês" target="_blank" class="text-xl">Fale Conosco</a>
                    </div>
                </div>
                <div class="w-full text-center space-y-40">
                    <h1 class="intro-text text-2xl md:text-5xl md:text-6xl text-gray-900">
                        Anotar durante a sessão? <br>
                        Isso é <span class="text-aura">passado...</span>
                    </h1>
                    <button @click="goToWhatsapp()" class="experimente-button bg-aura rounded-2xl shadow-md p-4 px-4 sm:px-8 hover:bg-indigo-400 hover:shadow-none transition duration-300">
                        <p class="text-white text-base sm:text-xl font-semibold">Experimentar agora</p>
                    </button>
                </div>
            </div>
        </div>

        <!-- INTRO IMAGE -->
        <div class="h-screen intro-image">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <img src="../../../public/images/notebook_screen_2.png" class="intro-img w-full h-auto">
            </div>
        </div>

        <!-- IMAGINA LEMBRAR TUDO -->
        <div class="imagina-lembrar-tudo h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <p class="text-lg sm:text-3xl text-gray-500">
                        Psi, você conhece alguém que lembra <span class="text-aura">TUDO</span> que o paciente disse, desde a primeira sessão?
                    </p>
                </div>
            </div>
        </div>

        <!-- PRAZER, AURA -->
        <div class="prazer-aura h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <p class="prazer-aura-text text-lg sm:text-3xl text-gray-500">
                        Prazer, <span class="text-aura">Aura.</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- ANALISES ASSERTIVAS -->
        <div class="analises-assertivas h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <p class="analises-assertivas-text text-gray-500 text-lg sm:text-3xl">
                        Somos aquilo que faltava para <span class="text-aura">análises ainda mais assertivas.</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gray-100">
            <!-- ANSIEDADE SEMANAL -->
            <div class="charts-ansiedade-semana h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-75 h-75 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg">Oscilação da ansiedade durante a semana</p>
                        <img src="../../../public/images/ansiedade_semanal.png" class="w-auto h-auto rounded-2xl">
                    </div>
                </div>
            </div>

            <!-- FELICIDADE X TRISTEZA -->
            <div class="charts-felicidade-x-tristeza opacity-0 h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-75 h-75 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg">Felicidade x Tristeza</p>
                        <img src="../../../public/images/felicidade_x_tristeza.png" class="w-auto h-auto rounded-2xl">
                    </div>
                </div>
            </div>

            <!-- FELICIDADE SEMANAL -->
            <div class="charts-oscilacao-felicidade h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-75 h-75 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg">Oscilação da felicidade durante a semana</p>
                        <img src="../../../public/images/oscilacao_felicidade_semanal.png" class="w-auto h-auto rounded-2xl">
                    </div>
                </div>
            </div>

            <!-- TOPICOS RELACIONADOS COM TRAUMA -->
            <div class="charts-oscilacao-felicidade h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-50 h-50 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg mb-5">Tópicos relacionados com "trauma"</p>
                        <img src="../../../public/images/palavras_relacionadas_com_trauma.png" class="w-75 h-75 rounded-2xl mx-auto">
                    </div>
                </div>
            </div>

            <!-- TRISTEZA MENSAL -->
            <div class="charts-oscilacao-felicidade h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-75 h-75 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg">Tristeza ao longo dos meses</p>
                        <img src="../../../public/images/oscilacao_tristeza_mensal.png" class="w-auto h-auto rounded-2xl">
                    </div>
                </div>
            </div>

            <!-- PIE CHART ESPERANCA -->
            <div class="charts h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="bg-white rounded-2xl w-75 h-75 sm:w-100 sm:h-100 shadow-lg p-3 mx-3">
                        <p class="w-full text-center text-sm sm:text-lg">Percentual de esperança</p>
                        <img src="../../../public/images/rate_esperanca.png" class="w-85 h-85 rounded-2xl mx-auto">
                    </div>
                </div>
            </div>

            <!-- E MUITOS OUTROS -->
            <div class="e-muitos-outros h-screen flex items-center justify-center static">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                    <div class="w-full text-center">
                        <p class="e-muitos-outros-text text-gray-500 text-lg sm:text-3xl">
                            E muitos outros...
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ISSO TUDO É SOBRE -->
        <div class="isso-tudo-e-sobre h-screen bg-white flex items-center justify-center static mx-3">
            <div class="w-full mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="isso-tudo-e-sobre-text text-2xl md:text-5xl text-gray-500">
                        Isso tudo é sobre:
                    </h1>
                </div>
            </div>
        </div>

        <!-- COISA 1 -->
        <div class="thing-1 h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-1-text text-2xl md:text-3xl text-gray-500">
                        Poder voltar em <span class="text-aura">qualquer</span> momento da sessão...
                        <br>
                        de <span class="text-aura">qualquer</span> paciente.
                    </h1>
                </div>
            </div>
        </div>

        <!-- NB SCREEN 2 -->
        <div class="nb-screen-2 h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <img src="../../../public/images/notebook_screen.png" class="w-200 h-auto nb-screen-2-img">
            </div>
        </div>

        <!-- COISA 2 -->
        <div class="thing-2 h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-2-text opacity-0 text-2xl md:text-3xl text-gray-500">
                        É sobre ter <span class="span-seg-max text-aura">segurança máxima</span> de informações.
                    </h1>
                </div>
            </div>
        </div>

        <!-- COISA 3 -->
        <div class="thing-3 h-screen bg-white flex items-center justify-center static mx-3">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full text-center">
                    <h1 class="thing-3-text text-2xl md:text-3xl text-gray-500">
                        É sobre aceitar <span class="span-seg-max text-aura">a nova era.</span>
                    </h1>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="faq h-screen bg-white flex items-center justify-center static">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-20">
                <div class="w-full space-y-4 mx-3">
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
                <div class="space-y-4 p-4 mx-3">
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

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';

const { locale } = useI18n();
const langue = ref(localStorage.getItem('langue') || 'FR');
const services = ref([
    {
        icon: '🛒',
        title: 'sv_one',
        desc: 'desc_sv_one',
    },
    {
        icon: '🔒',
        title: 'sv_two',
        desc: 'desc_sv_two',
    },
    {
        icon: '🚚',
        title: 'sv_three',
        desc: 'desc_sv_three',
    },
    {
        icon: '💬',
        title: 'sv_four',
        desc: 'desc_sv_four',
    },
    {
        icon: '💼',
        title: 'sv_five',
        desc: 'desc_sv_five',
    },
    {
        icon: '🎁',
        title: 'sv_six',
        desc: 'desc_sv_six',
    },
]);

watch(langue, (val) => {
    localStorage.setItem('langue', val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent('langue-changed', { detail: val }));
});

onMounted(() => {
    window.addEventListener('langue-changed', e => { langue.value = e.detail; });
});
</script>

<template>
    <section id="services"
        class="flex flex-col items-center justify-center max-w-[1300px] gap-10 md:gap-20 p-5 md:p-20">
        <h2 class="text-xl md:text-3xl text-white font-semibold text-center">{{ $t('st_text') }}</h2>

        <div class="container grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-8 w-full">
            <div class="service-card rounded-3xl p-5 md:p-10 text-center relative border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
                v-for="(service, idx) in services" :key="idx" data-aos="fade-up" data-aos-delay="300">
                <div class="icon text-[2rem] mb-[18px] text-a58a6d">{{ service.icon }}</div>
                <h3 class="text-[1rem] font-semibold mb-[10px] text-primary">{{ $t(service.title) }}</h3>
                <p class="text-[.8rem] text-whitef1f1f1/75">{{ $t(service.desc) }}</p>
            </div>
        </div>
    </section>
</template>

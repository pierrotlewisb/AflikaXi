<script setup>
import { ref, onMounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import Search from './Search.vue';
import { Link } from '@inertiajs/vue3';

const { locale } = useI18n();
const langue = ref(localStorage.getItem('langue') || 'FR');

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
    <section id="home" class="acceuil flex items-center justify-center flex-col gap-10 p-10 md:p-20">
        <div class="title text-whitef1f1f1 text-center font-bold flex items-center justify-center flex-col gap-5">
            <h2 class="text-xl md:text-3xl">{{ $t('bienvenue') }}</h2>
            <img src="/images/Aflikaxi.png" alt="Aflikaxi text">
            <h5 class="text-sm md:text-xl">({{ $t('slogan_acceuil') }})</h5>
        </div>
        <div class="btns flex flex-col sm:flex-row items-center justify-center gap-3 mt-2 mb-4">
            <Link :href="route('Home') + '#tarifs'"
                class="btn-register font-medium transition-colors text-whitef1f1f1 bg-primary text-[14px] rounded-3xl py-3 px-5">
                {{ $t('btn_demarrer') }}</Link>

            <Link v-if="$page.props.auth.user" :href="route('dashboard')"
                class="btn-login font-medium transition-colors text-primary bg-whitef1f1f1 text-[14px] rounded-3xl py-3 px-5">
                {{ $t('btn_dash') }}
            </Link>

            <Link v-else :href="route('login')"
                class="btn-login font-medium transition-colors text-primary bg-whitef1f1f1 text-[14px] rounded-3xl py-3 px-5">
                {{ $t('btn_login') }}
            </Link>
        </div>
        <Search />
    </section>
</template>

<style scoped>
.title :where(h2, h5) {
    -webkit-text-stroke: 1px #A58A6D;
}
</style>

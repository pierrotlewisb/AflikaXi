<script setup>
    import { ref, onMounted, watch } from 'vue';
    import { useI18n }               from 'vue-i18n';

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
    <div class="mt-4 w-full bg-yellow-500/10 border border-yellow-400/40 text-yellow-200 p-3 rounded-3xl text-center">{{ $t('text_pecdd') }}</div>
</template>
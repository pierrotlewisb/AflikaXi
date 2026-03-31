<script setup>
    import { ref, onMounted, watch } from 'vue';
    import { useI18n }               from 'vue-i18n';

    const { locale} = useI18n();
    const langue = ref(localStorage.getItem('langue') || 'FR');
    const stats = ref([
        { value: 0, label: 'stat_users' },
        { value: 0, label: 'stat_articles' },
        { value: 0, label: 'stat_ventes' },
        { value: 0, label: 'stat_users_actif' },
    ]);
    const targetStats = [
        { value: 10, label: 'stat_users' },
        { value: 10,  label: 'stat_articles' },
        { value: 10,  label: 'stat_ventes' },
        { value: 8,   label: 'stat_users_actif' },
    ];

    function animateValue(idx, start, end, duration) {
        let startTimestamp = null
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp
            const progress = Math.min((timestamp - startTimestamp) / duration, 1)
            stats.value[idx].value = Math.floor(progress * (end - start) + start)
            if (progress < 1) {
                requestAnimationFrame(step)
            } else {
                stats.value[idx].value = end
            }
        }
        requestAnimationFrame(step)
    }

    watch(langue, (val) => {
        localStorage.setItem('langue', val);
        locale.value = val;
        window.dispatchEvent(new CustomEvent('langue-changed', { detail: val }));
    });

    onMounted(() => {
        stats.value.forEach((stat, idx) => {
            animateValue(idx, 0, targetStats[idx].value, 1200 + idx * 200)
        })
        window.addEventListener('langue-changed', e => { langue.value = e.detail; });
    })
</script>

<template>
    <section id="stats" class="flex flex-col items-center justify-center max-w-[1300px] gap-10 md:gap-20 p-5 md:p-20">
        <h2 class="text-xl md:text-3xl text-white font-semibold text-center">{{ $t('stat_text') }}</h2>
        <div class="w-full grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center p-5] md:p-7"
                v-for="(stat, idx) in stats"
                :key="idx"
                :style="{ animationDelay: `${idx * 0.18}s` }"
            >
                <div class="stat-value text-xl sm:text-[2.5rem] font-semibold text-primary mb-[10px]">+{{ stat.value }}</div>
                <div class="stat-label text-sm sm:text-[1.1rem] font-semibold text-whitef1f1f1">{{ $t(stat.label) }}</div>
            </div>
        </div>
    </section>
</template>

<style scoped>
    .stat-value {
        letter-spacing: 1px;
        animation: bounce 1.2s infinite alternate;
    }
    .stat-label {
        letter-spacing: 0.5px;
    }
    @keyframes bounce {
        to { transform: translateY(-8px);}
    }
</style>
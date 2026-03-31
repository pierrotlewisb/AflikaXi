<script setup>
    import { ref, onMounted, watch } from 'vue';
    import { useI18n }               from 'vue-i18n';

    const { locale} = useI18n();
    const langue = ref(localStorage.getItem('langue') || 'FR');
    const partenaires = ref([
        {
            id: 0,
            name: 'Orange',
            logo: '/images/Forme.svg'
        },
        {
            id: 1,
            name: 'MTN',
            logo: '/images/Forme.svg'
        },
        {
            id: 2,
            name: 'Canal+',
            logo: '/images/Forme.svg'
        },
        {
            id: 3,
            name: 'TotalEnergies',
            logo: '/images/Forme.svg'
        },
        {
            id: 4,
            name: 'Ecobank',
            logo: '/images/Forme.svg'
        },
        {
            id: 5,
            name: 'UBA',
            logo: '/images/Forme.svg'
        }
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
    <section id="partenaires" class="flex flex-col items-center justify-center max-w-[1300px] gap-10 md:gap-20 p-5 md:p-20">
        <h2 class="text-xl md:text-3xl text-white font-semibold text-center">{{ $t('partenaires_text') }}</h2>
        <div class="flex gap-10 w-full max-w-[700px] relative overflow-auto rounded-full no-scrollbar p-5 border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]">
            <div class="flex items-center justify-center"
                v-for="partenaire in partenaires"
                :key="partenaire.id"
            >
                <img class="row-logo  w-[50px] md:w-[100px] h-[50px] md:h-[100px] rounded-full object-contain bg-whitef1f1f1 shrink-0 lg:grayscale-100 transition-all duration-300"
                    :src="partenaire.logo" 
                    :alt="partenaire.name" 
                    loading="lazy"
                >
            </div>
        </div>
    </section>
</template>

<style scoped>
    .no-scrollbar {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .row-logo {
        animation: row-logo 35s linear infinite;
    }
    @keyframes row-logo {
        0% {
            transform: translate(0);
        }
        50% {
            transform: translate(calc(-150% - 128px));
        }
        100% {
            transform: translate(0);
        }
    }
</style>
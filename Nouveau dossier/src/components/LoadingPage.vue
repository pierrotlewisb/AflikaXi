<script setup>
    import { ref, onMounted } from 'vue';
    
    const loadingPage = ref(true);

    function getCookie(name) {
        const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : null;
    }
    function setCookie(name, value, days = 365) {
        const d = new Date();
        d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
        document.cookie = `${name}=${encodeURIComponent(value)};expires=${d.toUTCString()};path=/`;
    }

    onMounted(() => {
        if (typeof document !== 'undefined') {
            const seen = getCookie('loading_shown');
            if (seen) {
                loadingPage.value = false;
                return;
            }
            setCookie('loading_shown', '1', 365);
        }

        setTimeout(() => {
            loadingPage.value = false;
        }, 2000); 
    });
</script>

<template>
    <div v-if="loadingPage" class="loading-page fixed top-0 left-0 w-screen h-screen bg-whitef1f1f1 flex items-center justify-center p-4">
        <div class="frame w-[200px] sm:w-[400px] h-[200px] sm:h-[400px]"></div>
    </div>
</template>

<style scoped>
    .loading-page {
        z-index: 9999;
        transition: opacity 0.4s;
    }
    .loading-page .frame {
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center center;
        animation: ShowLogo 2s ease-out infinite;
    }
    @keyframes ShowLogo {
        0% {
            background-image: url('/images/logo_typographique_2.svg');
            transform: translateY(-100%);
        }
        25% {
            background-image: url('/images/logo_typographique_2.svg');
            transform: translateY(50%);
        }
        50% {
            background-image: url('/images/logo_typographique_2.svg');
            transform: translateY(0);
        }
        100% {
            background-image: url('/images/logo_typographique.svg');
            transform: translateY(0);
        }
    }
</style>
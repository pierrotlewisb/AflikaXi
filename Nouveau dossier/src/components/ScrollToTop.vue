<script setup>
    import { ref, onMounted, onBeforeUnmount } from 'vue';

    const showScrollTop = ref(false);
    function handleScroll() {
        showScrollTop.value = window.scrollY > 200;
    }

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    onMounted(() => {
        window.addEventListener('scroll', handleScroll);
    });

    onBeforeUnmount(() => {
        window.removeEventListener('scroll', handleScroll);
    });
</script>

<template>
    <button class="UpButton bg-green0c7634 text-whitef1f1f1 rounded-full w-[50px] h-[50px] flex items-center justify-center text-[24px] cursor-pointer"
        v-if="showScrollTop"
        @click="scrollToTop"
    ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentcolor" d="m13 5.586l-4.707 4.707a.999.999 0 1 0 1.414 1.414L12 9.414V17a1 1 0 1 0 2 0V9.414l2.293 2.293a.997.997 0 0 0 1.414 0a1 1 0 0 0 0-1.414z"/></svg></button>
</template>

<style scoped>
    .UpButton {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 200;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }
    .UpButton:hover {
        transform: scale(1.1);
    }
    .UpButton:active {
        transform: scale(0.9);
    }
</style>

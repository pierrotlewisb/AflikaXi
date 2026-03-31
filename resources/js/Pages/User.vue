<script setup>
import { ref, onMounted, watch } from "vue";
import HeaderUser from "../Components/HeaderUser.vue";
import TbdAcheteur from "../Components/TbdAcheteur.vue";
import TbdVendeur from "../Components/TbdVendeur.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const tbd = ref(localStorage.getItem("tbd") || "TbdA");

watch(tbd, (val) => {
    localStorage.setItem("tbd", val);
    window.dispatchEvent(new CustomEvent("tbd-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("tbd-changed", (e) => {
        window.location.href = "./index";
        tbd.value = e.detail;
    });
});
</script>

<template>

    <div class="appHtml flex-col">
    <HeaderUser />
    <template v-if="tbd === 'TbdA'">
        <TbdAcheteur />
    </template>
    <template v-else>
        <TbdVendeur />
    </template>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
    </div>
</template>

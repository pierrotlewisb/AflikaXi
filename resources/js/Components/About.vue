<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");

watch(langue, (val) => {
    localStorage.setItem("langue", val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent("langue-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
});
</script>

<template>
    <section
        id="about"
        class="flex flex-col items-center justify-center max-w-[1300px] gap-10 md:gap-20 p-5 md:p-20"
    >
        <h2 class="text-xl md:text-3xl text-white font-semibold text-center">
            {{ $t("about_text") }}
        </h2>
        <p
            class="text-[.8rem] md:text-[1.2rem] text-whitef1f1f1 text-center"
            data-aos="fade-up"
            data-aos-delay="300"
        >
            {{ $t("about_desc_pone") }} <br /><br />
            <a href="./register" class="text-primary font-semibold underline">{{
                $t("about_desc_ptwo")
            }}</a>
            {{ $t("about_desc_pthree") }}
        </p>
    </section>
</template>

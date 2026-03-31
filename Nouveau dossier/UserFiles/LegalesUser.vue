<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
}

watch(langue, (val) => {
    localStorage.setItem("langue", val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent("langue-changed", { detail: val }));
});
watch(tbd, (val) => {
    localStorage.setItem("tbd", val);
    window.dispatchEvent(new CustomEvent("tbd-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });
});
</script>

<template>
    <div class="appHtml flex-col">
        <HeaderUser />
        <section id="cgv"
            class="cgv-section flex flex-col items-start justify-start gap-2 p-5 md:p-10 max-w-[1300px] mb-4" <!--
            data-aos="fade-up" -->
            >
            <h2 class="text-xl md:text-3xl font-bold mb-2 text-whitef1f1f1">
                {{ $t("cgv") }}
            </h2>
            <div class="container w-full">
                <h3 class="font-bold mb-2 text-whitef1f1f1">
                    {{ $t("cgv_title1") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("cgv_content1") }}</p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("cgv_title2") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("cgv_content2") }}</p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("cgv_title3") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("cgv_content3") }}</p>
            </div>
        </section>
        <section id="mentions"
            class="cgv-section flex flex-col items-start justify-start gap-2 p-5 md:p-10 max-w-[1300px] mb-4" <!--
            data-aos="fade-up" -->
            >
            <h2 class="text-xl md:text-3xl font-bold mb-2 text-whitef1f1f1">
                {{ $t("mentions_legales") }}
            </h2>
            <div class="container w-full">
                <h3 class="font-bold mb-2 text-whitef1f1f1">
                    {{ $t("mentions_title1") }}
                </h3>
                <p class="text-whitef1f1f1/75">
                    {{ $t("mentions_content1") }}
                    <a href="mailto:contact@aflikaxi.com" class="underline text-blue6366f1/75">contact@aflikaxi.com</a>
                </p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("mentions_title2") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("mentions_content2") }}</p>
            </div>
        </section>
        <section id="faq"
            class="cgv-section flex flex-col items-start justify-start gap-2 p-5 md:p-10 max-w-[1300px] mb-4" <!--
            data-aos="fade-up" -->
            >
            <h2 class="text-xl md:text-3xl font-bold mb-2 text-whitef1f1f1">
                {{ $t("faq") }}
            </h2>
            <div class="container w-full">
                <h3 class="font-bold mb-2 text-whitef1f1f1">{{ $t("faq_q1") }}</h3>
                <p class="text-whitef1f1f1/75">{{ $t("faq_a1") }}</p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("faq_q2") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("faq_a2") }}</p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("faq_q3") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("faq_a3") }}</p>
            </div>
        </section>
        <section id="pdc"
            class="cgv-section flex flex-col items-start justify-start gap-2 p-5 md:p-10 max-w-[1300px] mb-4" <!--
            data-aos="fade-up" -->
            >
            <h2 class="text-xl md:text-3xl font-bold mb-2 text-whitef1f1f1">
                {{ $t("politique_confidentialite") }}
            </h2>
            <div class="container w-full">
                <h3 class="font-bold mb-2 text-whitef1f1f1">
                    {{ $t("pdc_title1") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("pdc_content1") }}</p>
                <h3 class="font-bold mt-4 mb-2 text-whitef1f1f1">
                    {{ $t("pdc_title2") }}
                </h3>
                <p class="text-whitef1f1f1/75">{{ $t("pdc_content2") }}</p>
            </div>
        </section>
        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>

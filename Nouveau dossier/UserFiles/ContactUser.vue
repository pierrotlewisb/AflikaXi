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
const nom = ref("");
const email = ref("");
const message = ref("");
const error = ref("");

function handleContact(e) {
    e.preventDefault();
    error.value = "";
    if (!nom.value || !email.value || !message.value) {
        error.value = "form_vrtlc";
        return;
    }
    success.value = "form_sm_one";
    nom.value = "";
    email.value = "";
    message.value = "";
}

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
    <section
        id="contact"
        class="flex flex-col gap-10 items-center justify-center p-5 md:p-10 max-w-[1300px]"
    >
        <h2
            class="text-xl md:text-3xl text-center font-bold animate-fade-in text-whitef1f1f1"
        >
            {{ $t("contact_text") }}
        </h2>
        <p class="text-whitef1f1f1/75 text-center max-w-2xl text-[1rem]">
            {{ $t("contact_subtext") }}
        </p>
        <form
            class="w-full max-w-lg flex flex-col gap-4"
            action="#"
            method="POST"
            @submit="handleContact"
        >
            <input
                type="text"
                v-model="nom"
                :placeholder="$t('votre_nom')"
                class="bg-transparent p-[15px] text-left text-whitef1f1f1 w-full text-[14px] border-b-[2px] border-b-solid border-b-primary"
            />
            <input
                type="email"
                v-model="email"
                :placeholder="$t('votre_email')"
                class="bg-transparent p-[15px] text-left text-whitef1f1f1 w-full text-[14px] border-b-[2px] border-b-solid border-b-primary"
            />
            <textarea
                rows="5"
                v-model="message"
                :placeholder="$t('votre_message')"
                class="resize-none bg-transparent p-[15px] text-lef text-whitef1f1f1 w-full text-[14px] border-b-[2px] border-b-solid border-b-primary"
            ></textarea>
            <button
                type="submit"
                name="send"
                class="text-whitef1f1f1 font-semibold rounded-3xl transition bg-primary py-[10px] px-[15px] text-[.9rem]"
            >
                {{ $t("btn_envoyer") }}
            </button>
            <div v-if="error" class="text-redd4183d text-sm text-center mt-2">
                {{ $t(error) }}
            </div>
            <div
                v-if="success"
                class="text-green0c7634 text-sm text-center mt-2"
            >
                {{ $t(success) }}
            </div>
        </form>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</div>
</template>

<style scoped>
#contact h2 {
    line-height: 1.2;
}
#contact p {
    line-height: 1.5;
}
#contact form button {
    transition: background-color 0.3s ease;
}
</style>

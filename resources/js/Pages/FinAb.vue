<script setup>
import { ref, onMounted, watch } from "vue";
import { convertirPrix } from "../utils/currency.js";
import { useI18n } from "vue-i18n";

const { locale, messages } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tarifSelectionne = ref(localStorage.getItem("tarif") || "Gratuit");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const tarifs = ref([
    {
        id: 0,
        badge: "Gratuit",
        price: 0,
        options: "options_tarif_gratuit",
    },
    {
        id: 1,
        badge: "Mensuel",
        price: 2500.0,
        options: "options_tarif_mensuel",
    },
    {
        id: 2,
        badge: "Annuel",
        price: 22500.0,
        options: "options_tarif_annuel",
    },
]);

function getOptions(optionsKey) {
    return messages.value[locale.value][optionsKey] || [];
}

// function goToRegister(badge) {
//     localStorage.setItem('tarif', badge);
//     tarifSelectionne.value = badge;
//     window.location.href = './register';
// }

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
}

watch(langue, (val) => {
    localStorage.setItem("langue", val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent("langue-changed", { detail: val }));
});
watch(devise, (val) => {
    localStorage.setItem("devise", val);
    window.dispatchEvent(new CustomEvent("devise-changed", { detail: val }));
});
watch(tarifSelectionne, (val) => {
    localStorage.setItem("tarif", val);
    window.dispatchEvent(new CustomEvent("tarif-changed", { detail: val }));
});
watch(tbd, (val) => {
    localStorage.setItem("tbd", val);
    window.dispatchEvent(new CustomEvent("tbd-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
        locale.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("tarif-changed", (e) => {
        tarifSelectionne.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });
});
</script>

<template>
    <section
        id="tarifs"
        class="max-w-[1300px] mx-auto flex flex-col items-center gap-5 md:gap-10 p-5 md:p-20"
    >
        <a href="./" class="bg-redd4183d text-whitef1f1f1 p-3 rounded-3xl">{{
            $t("retour_text")
        }}</a>
        <h2
            class="text-xl md:text-3xl text-whitef1f1f1 font-semibold text-center"
        >
            {{ $t("abfin") }} <br />
            <span
                class="text-sm md:text-lg text-whitef1f1f1/75 font-semibold text-center italic"
                >{{ $t("souscrire_new") }}</span
            >
        </h2>
        <div
            class="container gap-5 md:gap-10 w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3"
        >
            <div
                class="tarif group tarif-card p-5 rounded-3xl flex flex-col items-start justify-start gap-5 border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
                v-for="tarif in tarifs"
                :key="tarif.id"
                :class="{ 'tarif-mensuel': tarif.badge === 'Mensuel' }"
            >
                <div
                    class="top w-full flex flex-col items-start justify-start gap-4"
                >
                    <div
                        class="badge p-2 rounded-[9px] text-xs text-whitef1f1f1 bg-green0c7634 text-center"
                    >
                        {{
                            tarif.badge === "Gratuit"
                                ? $t("bg_one")
                                : tarif.badge === "Mensuel"
                                ? $t("bg_two")
                                : $t("bg_three")
                        }}
                    </div>
                    <h2
                        class="text-2xl md:text-4xl text-whitef1f1f1 font-semibold break-words break-all"
                    >
                        {{ convertirPrix(tarif.price, devise, langue) }}
                    </h2>
                </div>
                <ul class="center text-whitef1f1f1/75 flex flex-col gap-2">
                    <li
                        v-for="(option, index) in getOptions(tarif.options)"
                        :key="index"
                        class="option text-sm italic"
                    >
                        {{ option }}
                    </li>
                </ul>
                <div class="bottom flex items-center justify-center w-full">
                    <!-- <button @click="goToRegister(tarif.badge)" class="w-full rounded-[9px] bg-primary text-whitef1f1f1 p-4 text-center text-sm" :class="{ 'button-mensuel': tarif.badge === 'Mensuel' }">{{$t('btn_souscrire')}}</button> -->
                    <button
                        class="w-full rounded-[9px] bg-primary text-whitef1f1f1 p-4 text-center text-sm"
                        :class="{ 'button-mensuel': tarif.badge === 'Mensuel' }"
                    >
                        {{ $t("btn_souscrire") }}
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.tarif-mensuel {
    border-color: #a58a6d !important;
    background: #a58a6d !important;
}
.button-mensuel {
    background-color: #f1f1f1 !important;
    color: #202020 !important;
}
</style>

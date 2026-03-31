<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import Cookies from "../Components/Cookies.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const email = ref("");
const error = ref("");
const success = ref("");

function handleForgotMdp(e) {
    e.preventDefault();
    error.value = "";
    if (!email.value) {
        error.value = "form_vrtlc";
        return;
    }
    success.value = "fmdp_sm";
    email.value = "";
    password.value = "";
}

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
    <div class="imageForgotMdp max-lg:hidden lg:w-1/3 min-h-screen">
        <img
            src="/images/form_fwp.png"
            alt="ForgotMdp Image"
            class="min-h-screen w-full"
        />
    </div>
    <div
        class="flex min-h-full w-full lg:w-2/3 flex-1 flex-col justify-center px-6 py-6 lg:px-8 bg-whitef1f1f1"
    >
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <a href="/"
                ><img
                    class="mx-auto h-28 w-auto"
                    src="/images/icone.svg"
                    alt="Aflikaxi Logo"
            /></a>
            <h2
                class="mt-5 text-center text-xl sm:text-2xl/9 font-bold tracking-tight text-black202020"
            >
                <a href="./mot-de-passe-oublie">{{ $t("fmdp_title") }}</a>
            </h2>
        </div>

        <div class="flex flex-col gap-4 mt-6 sm:mx-auto sm:w-full sm:max-w-sm">
            <form
                class="space-y-6"
                action="#"
                method="POST"
                @submit="handleForgotMdp"
            >
                <div>
                    <label
                        for="email"
                        class="block text-xs sm:text-sm font-medium text-black202020"
                        >{{ $t("form_input_one") }}</label
                    >
                    <div class="mt-2">
                        <input
                            v-model="email"
                            type="email"
                            name="email"
                            id="email"
                            autocomplete="email"
                            required
                            class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                        />
                    </div>
                </div>

                <div>
                    <button
                        type="submit"
                        name="valider"
                        class="flex w-full justify-center rounded-[10px] bg-green0c7634 hover:bg-black202020 px-3 py-2 text-sm sm:text-[16px] font-semibold text-white shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    >
                        {{ $t("btn_fmdp") }}
                    </button>
                    <div
                        v-if="error"
                        class="text-redd4183d text-sm text-center"
                    >
                        {{ $t(error) }}
                    </div>
                    <div
                        v-if="success"
                        class="text-green0c7634 text-sm text-center"
                    >
                        {{ $t(success) }}
                    </div>
                </div>
            </form>

            <a
                href="./login"
                class="text-left text-xs sm:text-sm text-blue6366f1 font-semibold w-full underline"
                >{{ $t("retour_text") }}</a
            >
        </div>
    </div>
    <Cookies />
</template>

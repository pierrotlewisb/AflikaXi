<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";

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
    <footer class="py-[40px] px-[20px] bg-black202020 w-full">
        <div
            class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 border-b border-gray-700 pb-8"
        >
            <div class="flex flex-col justify-center gap-5">
                <a :href="route('dashboard')" class="flex items-center gap-2 mb-4">
                    <img
                        src="/images/logo_header.png"
                        alt="Aflikaxi"
                        class="h-[75px] w-[150px]"
                    />
                </a>
                <p class="text-sm text-whitef1f1f1/75">
                    {{ $t("slogan_acceuil") }}. {{ $t("slogan_footer") }}
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-[1.25rem] mb-5 text-primary">
                    {{ $t("div_two_title") }}
                </h3>
                <ul class="flex flex-col gap-3 text-sm">
                    <li class="text-whitef1f1f1">
                        <span
                            @click="goToTbd('TbdA')"
                            class="transition text-whitef1f1f1 text-xs cursor-pointer"
                            >{{ $t("tbd_txt") }} {{ $t("ach_txt") }}</span
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <span
                            @click="goToTbd('TbdV')"
                            class="transition text-whitef1f1f1 text-xs cursor-pointer"
                            >{{ $t("tbd_txt") }} {{ $t("ven_txt") }}</span
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./mes-ventes"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("gerer_mes") }} {{ $t("v_txt") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./mes-commandes"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("gerer_mes") }} {{ $t("com_txt") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./mes-articles"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("gerer_mes") }} {{ $t("articles") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./articles"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("tou_art") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./blog"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("blog") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./contact"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("contact") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./profil"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("profil_txt") }}</a
                        >
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-[1.25rem] mb-5 text-primary">
                    {{ $t("div_three_title") }}
                </h3>
                <ul class="flex flex-col gap-3 text-sm">
                    <li class="text-whitef1f1f1">
                        <a
                            href="./legales#cgv"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("cgv") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./legales#mentions"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("mentions_legales") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./legales#faq"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("faq") }}</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        <a
                            href="./legales#pdc"
                            class="transition text-whitef1f1f1 text-xs"
                            >{{ $t("politique_confidentialite") }}</a
                        >
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-[1.25rem] mb-5 text-primary">
                    {{ $t("contact") }}
                </h3>
                <ul class="flex flex-col gap-3 text-sm">
                    <li class="text-whitef1f1f1">
                        {{ $t("email_text") }}:
                        <a
                            href="mailto:contact@aflikaxi.com"
                            class="transition text-whitef1f1f1 text-xs"
                            >contact@aflikaxi.com</a
                        >
                    </li>
                    <li class="text-whitef1f1f1">
                        {{ $t("tel_text") }}:
                        <a
                            href="tel:+2290100000000"
                            class="transition text-whitef1f1f1 text-xs"
                            >+229 01 00 00 00 00</a
                        >
                    </li>
                </ul>
                <br />
                <div class="flex gap-4 mt-4">
                    <a
                        href="#"
                        aria-label="Facebook"
                        class="transition text-whitef1f1f1 text-xs"
                        ><svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                        >
                            <path
                                fill="currentcolor"
                                d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4z"
                            /></svg>
                    ></a>
                    <a
                        href="#"
                        aria-label="Instagram"
                        class="transition text-whitef1f1f1 text-xs"
                        ><svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                        >
                            <path
                                fill="currentcolor"
                                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3"
                            /></svg>
                    ></a>
                    <a
                        href="#"
                        aria-label="Twitter"
                        class="transition text-whitef1f1f1 text-xs"
                        ><svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                        >
                            <path
                                fill="currentcolor"
                                d="M16.6 5.82s.51.5 0 0A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6c0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64c0 3.33 2.76 5.7 5.69 5.7c3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48"
                            /></svg>
                    ></a>
                </div>
            </div>
        </div>
        <div class="text-center text-xs text-primary mt-8">
            &copy; {{ new Date().getFullYear() }} Aflikaxi.
            {{ $t("droits_reserves") }}
        </div>
    </footer>
</template>

<style scoped>
ul li a:hover,
ul li span:hover {
    border-bottom: 2px solid #a58a6d;
}
</style>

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

// Données du profil
const userProfile = ref({
    nom: "ZOZO",
    prenom: "Jean",
    email: "zozojean@email.com",
    telephone: "+2290100000000",
    adresse: "Benin, Ab-Calavi",
    dateNaissance: "15/03/2005",
    profession: "Marchant",
});

const isEditing = ref(false);
const editedProfile = ref({ ...userProfile.value });

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
}

function editProfile() {
    isEditing.value = true;
    editedProfile.value = { ...userProfile.value };
    window.location.href = "./profil#infosUser";
}

function saveProfile() {
    userProfile.value = { ...editedProfile.value };
    isEditing.value = false;
}

function cancelEdit() {
    isEditing.value = false;
    editedProfile.value = { ...userProfile.value };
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
    <HeaderUser />
    <section
        class="flex flex-col gap-5 items-center justify-center max-w-[1300px] p-5 sm:p-10"
    >
        <div class="w-full">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="relative">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-whitef1f1f1 text-4xl font-bold"
                    >
                        {{ userProfile.prenom[0] }}{{ userProfile.nom[0] }}
                    </div>
                    <button
                        class="absolute bottom-2 right-2 bg-blue6366f1 text-whitef1f1f1 p-2 rounded-full shadow-lg hover:bg-blue-600 transition-colors"
                    >
                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-xl sm:text-3xl font-bold text-whitef1f1f1">
                        {{ userProfile.prenom }} {{ userProfile.nom }}
                    </h1>
                    <p class="text-whitef1f1f1/75 mt-2">
                        {{ userProfile.profession }}
                    </p>
                    <p class="text-whitef1f1f1/75 mt-1">
                        {{ userProfile.email }}
                    </p>

                    <div
                        class="flex gap-4 mt-4 justify-center md:justify-start"
                    >
                        <button
                            @click="editProfile"
                            class="bg-blue6366f1 text-whitef1f1f1 px-6 py-2 rounded-lg hover:bg-blue-600 transition-colors flex items-center gap-2"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                />
                            </svg>
                            {{ $t("btn_modifier_p") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            id="infosUser"
            class="rounded-3xl shadow-lg p-6 w-full border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
        >
            <h2 class="text-xl font-semibold text-whitef1f1f1 mb-4">
                {{ $t("infos_p") }}
            </h2>

            <div class="space-y-4">
                <div v-if="!isEditing" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("form_input_nom")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.nom }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("form_input_prenoms")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.prenom }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("email_text")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.email }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("tel_text")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.telephone }}
                        </p>
                    </div>
                    <div class="col-span-2">
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("form_input_adresse")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.adresse }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("form_input_ddn")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.dateNaissance }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-whitef1f1f1/75">{{
                            $t("form_input_profession")
                        }}</label>
                        <p class="font-medium text-whitef1f1f1">
                            {{ userProfile.profession }}
                        </p>
                    </div>
                </div>

                <div v-else class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("form_input_nom")
                            }}</label>
                            <input
                                v-model="editedProfile.nom"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("form_input_prenoms")
                            }}</label>
                            <input
                                v-model="editedProfile.prenom"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("email_text")
                            }}</label>
                            <input
                                v-model="editedProfile.email"
                                type="email"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("tel_text")
                            }}</label>
                            <input
                                v-model="editedProfile.telephone"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div class="col-span-1 sm:col-span-2">
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("form_input_adresse")
                            }}</label>
                            <input
                                v-model="editedProfile.adresse"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("form_input_ddn")
                            }}</label>
                            <input
                                v-model="editedProfile.dateNaissance"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1/75">{{
                                $t("form_input_profession")
                            }}</label>
                            <input
                                v-model="editedProfile.profession"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button
                            @click="saveProfile"
                            class="bg-green0c7634 text-whitef1f1f1 text-xs sm:text-sm px-6 py-2 rounded-lg hover:bg-green-600 transition-colors"
                        >
                            {{ $t("btn_save") }}
                        </button>
                        <button
                            @click="cancelEdit"
                            class="bg-gray-500 text-whitef1f1f1 text-xs sm:text-sm px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors"
                        >
                            {{ $t("btn_ann") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale, t } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const form = ref({
    company: "",
    contact: "",
    email: "",
    phone: "",
    website: "",
    message: "",
});
const errors = ref({});
const submitting = ref(false);
const success = ref("");
const error = ref("");

function validate() {
    errors.value = {};
    if (!form.value.company) errors.value.company = t("form_required");
    if (!form.value.contact) errors.value.contact = t("form_required");
    if (!form.value.email) errors.value.email = t("form_required");
    else if (!/^\S+@\S+\.\S+$/.test(form.value.email))
        errors.value.email = t("form_invalid_email");
    if (!form.value.phone) errors.value.phone = t("form_required");
    if (!form.value.message) errors.value.message = t("form_required");
    return Object.keys(errors.value).length === 0;
}

async function submitForm() {
    if (!validate()) return;
    submitting.value = true;
    success.value = "";
    try {
        await new Promise((resolve) => setTimeout(resolve, 800));
        success.value = t("submit_success_partner");

        form.value = {
            company: "",
            contact: "",
            email: "",
            phone: "",
            website: "",
            message: "",
        };
    } catch (e) {
        success.value = t("submit_error_partner");
    } finally {
        submitting.value = false;
    }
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
    <HeaderUser />
    <section
        class="flex flex-col gap-6 items-center p-5 md:p-10 max-w-[1300px] m-auto min-h-screen"
    >
        <h2 class="text-2xl md:text-3xl text-center font-bold text-whitef1f1f1">
            {{ t("partner_title") }}
        </h2>
        <p class="text-center text-sm md:text-base text-gray-200">
            {{ t("partner_subtitle") }}
        </p>
        <p class="text-center max-w-[700px] text-gray-300">
            {{ t("partner_intro") }}
        </p>

        <div class="w-full p-6 mt-4">
            <form @submit.prevent="submitForm" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label
                            class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                            >{{ t("form_company") }}</label
                        >
                        <input
                            v-model="form.company"
                            type="text"
                            class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                        />
                        <p
                            v-if="errors.company"
                            class="text-xs text-rose-400 mt-1"
                        >
                            {{ errors.company }}
                        </p>
                    </div>
                    <div>
                        <label
                            class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                            >{{ t("form_contact") }}</label
                        >
                        <input
                            v-model="form.contact"
                            type="text"
                            class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                        />
                        <p
                            v-if="errors.contact"
                            class="text-xs text-rose-400 mt-1"
                        >
                            {{ errors.contact }}
                        </p>
                    </div>
                    <div>
                        <label
                            class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                            >{{ t("form_email") }}</label
                        >
                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                        />
                        <p
                            v-if="errors.email"
                            class="text-xs text-rose-400 mt-1"
                        >
                            {{ errors.email }}
                        </p>
                    </div>
                    <div>
                        <label
                            class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                            >{{ t("form_phone") }}</label
                        >
                        <input
                            v-model="form.phone"
                            type="text"
                            class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                        />
                        <p
                            v-if="errors.phone"
                            class="text-xs text-rose-400 mt-1"
                        >
                            {{ errors.phone }}
                        </p>
                    </div>
                </div>

                <div>
                    <label
                        class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                        >{{ t("form_website") }}</label
                    >
                    <input
                        v-model="form.website"
                        type="text"
                        class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                    />
                </div>

                <div>
                    <label
                        class="block text-sm mb-1 font-semibold text-whitef1f1f1"
                        >{{ t("form_message") }}</label
                    >
                    <textarea
                        v-model="form.message"
                        rows="10"
                        class="w-full p-2 rounded bg-whitef1f1f1 text-black202020 resize-none"
                    ></textarea>
                    <p v-if="errors.message" class="text-xs text-rose-400 mt-1">
                        {{ errors.message }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="px-4 py-2 bg-primary rounded text-whitef1f1f1 text-sm"
                    >
                        <span v-if="!submitting">{{ t("form_submit") }}</span>
                        <span v-else>...</span>
                    </button>
                    <button
                        type="button"
                        @click="
                            form = {
                                company: '',
                                contact: '',
                                email: '',
                                phone: '',
                                website: '',
                                message: '',
                            }
                        "
                        class="px-4 py-2 bg-gray-600 rounded text-whitef1f1f1 text-sm"
                    >
                        {{ t("form_reset") }}
                    </button>
                </div>

                <div
                    v-if="error"
                    class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-xs text-center mt-2"
                >
                    {{ $t(error) }}
                </div>
                <div
                    v-if="success"
                    class="bg-green0c7634 text-whitef1f1f1 p-2 rounded text-xs text-center mt-2"
                >
                    {{ $t(success) }}
                </div>
            </form>
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</template>

<script setup>
import { ref, watch, onMounted, computed } from "vue";
import { convertirPrix } from "../utils/currency.js";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";
import Cookies from "../Components/Cookies.vue";

const { locale, t } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const form = ref({
    pickup: "",
    delivery: "",
    distance: "",
    weight: "",
    dimensions: "",
    type: "standard",
    description: "",
    name: "",
    phone: "",
    date: "",
});
const errors = ref({});
const submitting = ref(false);
const success = ref("");
const error = ref("");

function validate() {
    errors.value = {};
    if (!form.value.pickup) errors.value.pickup = t("delivery_required");
    if (!form.value.delivery) errors.value.delivery = t("delivery_required");
    if (!form.value.distance || isNaN(parseFloat(form.value.distance)))
        errors.value.distance = t("delivery_invalid_number");
    if (!form.value.weight || isNaN(parseFloat(form.value.weight)))
        errors.value.weight = t("delivery_invalid_number");
    if (!form.value.name) errors.value.name = t("delivery_required");
    if (!form.value.phone) errors.value.phone = t("delivery_required");
    return Object.keys(errors.value).length === 0;
}

function calculateEstimateRaw() {
    const base = 1000.0;
    const perKm = 0.5;
    const perKg = 0.25;
    const expressMultiplier = 1.5;
    const distance = Math.max(0, parseFloat(form.value.distance || 0));
    const weight = Math.max(0, parseFloat(form.value.weight || 0));
    let price = base + distance * perKm + weight * perKg;
    if (form.value.type === "express") price *= expressMultiplier;

    const dims = (form.value.dimensions || "")
        .split("x")
        .map((s) => parseFloat(s));
    if (dims.length === 3 && dims.every((n) => !isNaN(n))) {
        const volume = (dims[0] * dims[1] * dims[2]) / 1000;
        if (volume > 100) price += 5;
    }
    return Math.max(0, Math.round(price * 100) / 100);
}

const estimate = computed(() => calculateEstimateRaw());

async function submitForm() {
    if (!validate()) return;
    submitting.value = true;
    success.value = "";
    try {
        await new Promise((resolve) => setTimeout(resolve, 900));
        success.value =
            t("delivery_submit_success") +
            " (" +
            t("delivery_estimate") +
            ": " +
            estimate.value +
            "€)";

        form.value = {
            pickup: "",
            delivery: "",
            distance: "",
            weight: "",
            dimensions: "",
            type: "standard",
            description: "",
            name: "",
            phone: "",
            date: "",
        };
        errors.value = {};
    } catch (e) {
        success.value = t("delivery_submit_error");
    } finally {
        submitting.value = false;
    }
}

function resetForm() {
    form.value = {
        pickup: "",
        delivery: "",
        distance: "",
        weight: "",
        dimensions: "",
        type: "standard",
        description: "",
        name: "",
        phone: "",
        date: "",
    };
    errors.value = {};
    success.value = "";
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
watch(devise, (val) => {
    localStorage.setItem("devise", val);
    window.dispatchEvent(new CustomEvent("devise-changed", { detail: val }));
});
watch(tbd, (val) => {
    localStorage.setItem("tbd", val);
    window.dispatchEvent(new CustomEvent("tbd-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });
});
</script>

<template>
    <HeaderUser />
    <section
        class="flex flex-col gap-8 items-center p-5 md:p-10 max-w-[1300px] m-auto min-h-screen"
    >
        <h2 class="text-2xl md:text-3xl text-center font-bold text-whitef1f1f1">
            {{ t("delivery_title") }}
        </h2>
        <p class="text-center text-sm md:text-base text-gray-200 max-w-[900px]">
            {{ t("delivery_intro") }}
        </p>

        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-6 mt-4">
            <div class="p-6">
                <h3 class="font-semibold mb-3 text-whitef1f1f1">
                    {{ t("delivery_features_title") }}
                </h3>
                <ul class="list-disc pl-5 text-sm space-y-2 text-whitef1f1f1">
                    <li>{{ t("delivery_feature_1") }}</li>
                    <li>{{ t("delivery_feature_2") }}</li>
                    <li>{{ t("delivery_feature_3") }}</li>
                    <li>{{ t("delivery_feature_4") }}</li>
                </ul>

                <div class="mt-6 text-whitef1f1f1">
                    <p class="text-sm">{{ t("delivery_note") }}</p>
                    <p class="mt-4 font-medium">
                        {{ t("delivery_estimate") }}:
                        <span class="text-lg">{{
                            convertirPrix(estimate, devise, langue)
                        }}</span>
                    </p>
                </div>
            </div>

            <div
                class="p-6 rounded-3xl border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
            >
                <form @submit.prevent="submitForm" class="flex flex-col gap-3">
                    <label class="text-sm font-semibold text-whitef1f1f1">{{
                        t("delivery_form_pickup")
                    }}</label>
                    <input
                        v-model="form.pickup"
                        type="text"
                        class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                    />
                    <p v-if="errors.pickup" class="text-xs text-rose-400">
                        {{ errors.pickup }}
                    </p>

                    <label
                        class="text-sm font-semibold text-whitef1f1f1 mt-2"
                        >{{ t("delivery_form_delivery") }}</label
                    >
                    <input
                        v-model="form.delivery"
                        type="text"
                        class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                    />
                    <p v-if="errors.delivery" class="text-xs text-rose-400">
                        {{ errors.delivery }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_distance")
                            }}</label>
                            <input
                                v-model="form.distance"
                                type="number"
                                step="0.1"
                                class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                            />
                            <p
                                v-if="errors.distance"
                                class="text-xs text-rose-400"
                            >
                                {{ errors.distance }}
                            </p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_weight")
                            }}</label>
                            <input
                                v-model="form.weight"
                                type="number"
                                step="0.1"
                                class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                            />
                            <p
                                v-if="errors.weight"
                                class="text-xs text-rose-400"
                            >
                                {{ errors.weight }}
                            </p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_dimensions")
                            }}</label>
                            <input
                                v-model="form.dimensions"
                                placeholder="Lxwxh"
                                class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_type")
                            }}</label>
                            <select
                                v-model="form.type"
                                class="w-full p-2 rounded bg-whitef1f1f1 cursor-pointer"
                            >
                                <option value="standard">
                                    {{ t("delivery_type_standard") }}
                                </option>
                                <option value="express">
                                    {{ t("delivery_type_express") }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <label class="text-sm mt-2 text-whitef1f1f1">{{
                        t("delivery_form_desc")
                    }}</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        class="w-full p-2 rounded bg-whitef1f1f1"
                    ></textarea>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_name")
                            }}</label>
                            <input
                                v-model="form.name"
                                class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                            />
                            <p v-if="errors.name" class="text-xs text-rose-400">
                                {{ errors.name }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm text-whitef1f1f1">{{
                                t("delivery_form_phone")
                            }}</label>
                            <input
                                v-model="form.phone"
                                class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                            />
                            <p
                                v-if="errors.phone"
                                class="text-xs text-rose-400"
                            >
                                {{ errors.phone }}
                            </p>
                        </div>
                    </div>

                    <label class="text-sm mt-2 text-whitef1f1f1">{{
                        t("delivery_form_date")
                    }}</label>
                    <input
                        v-model="form.date"
                        type="date"
                        class="w-full p-2 rounded bg-whitef1f1f1 text-black202020"
                    />

                    <div class="flex gap-3 mt-3">
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="px-4 py-2 bg-primary rounded text-whitef1f1f1 text-sm"
                        >
                            <span v-if="!submitting">{{
                                t("delivery_submit")
                            }}</span>
                            <span v-else>...</span>
                        </button>
                        <button
                            type="button"
                            @click="resetForm"
                            class="px-4 py-2 bg-gray-600 rounded text-whitef1f1f1 text-sm"
                        >
                            {{ t("delivery_reset") }}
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
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import Cookies from "../../Components/Cookies.vue";
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone_number: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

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
    <div class="appHtml bg-whitef1f1f1" style="height: 100vh;">
        <div
            class="flex min-h-full w-full lg:w-2/3 flex-1 flex-col justify-center px-6 py-6 lg:px-8 appHtml bg-whitef1f1f1"
            style="height: 100vh; padding-bottom: 0; padding-top: 0;"
        >
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <a href="/">
                    <img class="mx-auto h-28 w-auto" src="/images/icone.svg" alt="Aflikaxi Logo" />
                </a>
                <h2 class="mt-2 text-center text-xl sm:text-2xl/9 font-bold tracking-tight text-black202020">
                    {{ $t("register_form_title") }}
                </h2>
            </div>

            <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-sm">

                <!-- Boutons OAuth -->
                <div class="flex flex-col gap-3 mb-6">
                    <a
                        :href="route('socialite.redirect', { provider: 'google' })"
                        class="flex items-center justify-center gap-3 w-full rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        {{ $t("register_with_google") }}
                    </a>

                    <a
                        :href="route('socialite.redirect', { provider: 'facebook' })"
                        class="flex items-center justify-center gap-3 w-full rounded-[10px] border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24">
                            <path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        {{ $t("register_with_facebook") }}
                    </a>
                </div>

                <!-- Séparateur -->
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex-1 h-px bg-gray-300"></div>
                    <span class="text-xs text-gray-400">{{ $t("ou") }}</span>
                    <div class="flex-1 h-px bg-gray-300"></div>
                </div>

                <!-- Formulaire -->
                <form class="space-y-4" @submit.prevent="submit">

                    <!-- Prénom + Nom -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="first_name" class="block text-xs sm:text-sm font-medium text-black202020">
                                {{ $t("form_input_first_name") }}
                            </label>
                            <div class="mt-2">
                                <input
                                    v-model="form.first_name"
                                    type="text"
                                    id="first_name"
                                    autocomplete="given-name"
                                    required
                                    class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                                />
                                <InputError class="mt-2" :message="form.errors.first_name" />
                            </div>
                        </div>
                        <div>
                            <label for="last_name" class="block text-xs sm:text-sm font-medium text-black202020">
                                {{ $t("form_input_last_name") }}
                            </label>
                            <div class="mt-2">
                                <input
                                    v-model="form.last_name"
                                    type="text"
                                    id="last_name"
                                    autocomplete="family-name"
                                    required
                                    class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                                />
                                <InputError class="mt-2" :message="form.errors.last_name" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-medium text-black202020">
                            {{ $t("form_input_one") }}
                        </label>
                        <div class="mt-2">
                            <input
                                v-model="form.email"
                                type="email"
                                id="email"
                                autocomplete="email"
                                required
                                class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                            />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>
                    </div>

                    <div>
                        <label for="phone_number" class="block text-xs sm:text-sm font-medium text-black202020">
                            {{ $t("form_input_phone") }}
                            <span class="text-gray-400 font-normal text-xs ml-1">({{ $t("optional") }})</span>
                        </label>
                        <div class="mt-2">
                            <input
                                v-model="form.phone_number"
                                type="tel"
                                id="phone_number"
                                autocomplete="tel"
                                :placeholder="$t('form_phone_placeholder')"
                                class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                            />
                            <InputError class="mt-2" :message="form.errors.phone_number" />
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs sm:text-sm font-medium text-black202020">
                            {{ $t("form_input_two") }}
                        </label>
                        <div class="mt-2">
                            <input
                                v-model="form.password"
                                type="password"
                                id="password"
                                autocomplete="new-password"
                                required
                                class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                            />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                    </div>

                    <div>
                        <label for="confirm-password" class="block text-xs sm:text-sm font-medium text-black202020">
                            {{ $t("form_input_three") }}
                        </label>
                        <div class="mt-2">
                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                id="confirm-password"
                                autocomplete="new-password"
                                required
                                class="block w-full rounded-[10px] bg-white px-3 py-2 text-base text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2"
                            />
                            <InputError class="mt-2" :message="form.errors.password_confirmation" />
                        </div>
                    </div>

                    <div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex w-full justify-center rounded-[10px] bg-green0c7634 hover:bg-black202020 px-3 py-2 text-sm sm:text-[16px] font-semibold text-white shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-60"
                        >
                            {{ $t("btn_register") }}
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-xs sm:text-sm text-black202020">
                    {{ $t("register_form_deja_membre") }}
                    <a :href="route('login')" class="font-semibold text-blue6366f1">
                        {{ $t("register_form_deja_membre_link") }}
                    </a>
                </p>
            </div>
        </div>

        <div class="imageRegister max-lg:hidden lg:w-1/3 min-h-screen">
            <img
                src="/images/form_register.png"
                alt="Register Image"
                class="object-cover"
                style="min-height: 100vh;"
            />
        </div>
    </div>
    <Cookies />
</template>

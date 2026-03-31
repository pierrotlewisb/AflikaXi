<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import InputError from '@/Components/InputError.vue';

const { t } = useI18n();

defineProps({
    status: { type: String, default: null },
});

const form = useForm({ code: '' });
const resending = ref(false);

const submit = () => {
    form.post(route('two-factor.store'), {
        onFinish: () => form.reset('code'),
    });
};

const resend = async () => {
    resending.value = true;
    router.post(route('two-factor.resend'), {}, {
        onFinish: () => { resending.value = false; },
    });
};
</script>

<template>
    <div class="appHtml flex-col" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="w-full max-w-sm px-6 py-10">

            <!-- Logo -->
            <div class="text-center mb-6">
                <a href="/">
                    <img class="mx-auto h-28 w-auto" src="/images/icone.svg" alt="AflikaXi" />
                </a>
                <h2 class="mt-4 text-xl font-bold text-white">
                    {{ $t('two_factor_title') }}
                </h2>
                <p class="mt-2 text-sm text-whitef1f1f1">
                    {{ $t('two_factor_subtitle') }}
                </p>
            </div>

            <!-- Confirmation renvoi -->
            <div v-if="status === 'code-resent'" class="mb-4 text-sm text-green-600 text-center font-medium">
                {{ $t('two_factor_resent') }}
            </div>

            <!-- Formulaire -->
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label for="code" class="block text-sm font-medium text-whitef1f1f1 mb-2">
                        {{ $t('two_factor_code_label') }}
                    </label>
                    <input
                        v-model="form.code"
                        type="text"
                        id="code"
                        inputmode="numeric"
                        pattern="\d{6}"
                        maxlength="6"
                        autocomplete="one-time-code"
                        required
                        :placeholder="$t('two_factor_code_placeholder')"
                        class="block w-full rounded-[10px] bg-white px-3 py-3 text-xl text-center tracking-[0.5em] font-bold text-black202020 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-300 placeholder:tracking-normal focus:outline-2 focus:-outline-offset-2"
                    />
                    <InputError class="mt-2" :message="form.errors.code" />
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="flex w-full justify-center rounded-[10px] bg-green0c7634 hover:bg-black202020 px-3 py-2 text-sm font-semibold text-white shadow-xs transition disabled:opacity-60"
                >
                    {{ $t('two_factor_verify_btn') }}
                </button>
            </form>

            <!-- Renvoyer le code -->
            <div class="mt-6 text-center">
                <p class="text-sm text-whitef1f1f1">
                    {{ $t('two_factor_no_code') }}
                    <button
                        type="button"
                        :disabled="resending"
                        @click="resend"
                        class="font-semibold text-blue6366f1 hover:underline disabled:opacity-50"
                    >
                        {{ $t('two_factor_resend_btn') }}
                    </button>
                </p>
            </div>

            <!-- Retour connexion -->
            <div class="mt-4 text-center">
                <a :href="route('login')" class="text-xs text-gray-400 hover:text-gray-600">
                    ← {{ $t('two_factor_back_login') }}
                </a>
            </div>

        </div>
    </div>
</template>

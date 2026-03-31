<script setup>
    import { ref, onMounted } from 'vue'

    const showCookiePopup = ref(false)

    onMounted(() => {
        const cookieConsent = localStorage.getItem('cookieConsent')
        if (!cookieConsent) {
            setTimeout(() => {
                showCookiePopup.value = true
            }, 1000)
        }
    })

    const acceptCookies = () => {
        localStorage.setItem('cookieConsent', 'accepted')
        showCookiePopup.value = false
        
        console.log('Cookies acceptés')
    }

    const rejectCookies = () => {
        localStorage.setItem('cookieConsent', 'rejected')
        showCookiePopup.value = false
        
        console.log('Cookies refusés')
    }
</script>

<template>
    <div v-if="showCookiePopup" class="fixed inset-0 flex items-center justify-center bg-white/10 backdrop-filter backdrop-blur-[25px] z-50">
        <div class="bg-white rounded-3xl shadow-xl max-w-md w-full mx-4 p-6">
            <div class="flex justify-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">🍪</div>
            </div>
            
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">
                Gestion des cookies
            </h3>

            <p class="text-sm text-gray-600 text-center mb-6">
                Nous utilisons des cookies pour améliorer votre expérience sur notre site.
                Certains cookies sont essentiels au fonctionnement du site, d'autres nous aident
                à analyser et optimiser votre navigation.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">
                <button @click="rejectCookies"
                    class="flex-1 px-4 py-2 text-sm font-medium text-whitef1f1f1 bg-redd4183d border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Refuser
                </button>
                <button @click="acceptCookies"
                    class="flex-1 px-4 py-2 text-sm font-medium text-whitef1f1f1 bg-green0c7634 border rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Accepter
                </button>
            </div>
        </div>
    </div>
</template>
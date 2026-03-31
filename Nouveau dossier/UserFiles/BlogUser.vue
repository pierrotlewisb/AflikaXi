<script setup>
import { ref, onMounted, watch } from "vue";
import { blogs } from "../utils/blogItems";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const showModal = ref(false);
const selectedBlog = ref(null);

function openModal(blog) {
    selectedBlog.value = blog;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedBlog.value = null;
}

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
}

watch(showModal, (val) => {
    document.body.classList.toggle("modal-open", val);
});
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
        id="blog"
        class="blog-section flex flex-col gap-10 items-center p-5 md:p-10 max-w-[1300px] min-h-screen"
    >
        <h2
            class="text-xl md:text-3xl text-center font-bold animate-fade-in text-whitef1f1f1"
        >
            {{ $t("blog") }}
        </h2>
        <div
            class="container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 w-full m-auto"
        >
            <div
                class="blog-card animate-slide-up bg-white rounded-3xl overflow-hidden flex flex-col opacity-0 border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
                v-for="(blog, idx) in blogs"
                :key="idx"
                :style="{ animationDelay: `${idx * 0.18}s` }"
            >
                <img
                    :src="blog.image"
                    :alt="$t(blog.title)"
                    class="blog-image h-[140px] md:h-[180px] w-full object-cover"
                />
                <div class="blog-content p-[20px] flex flex-col gap-2 flex-1">
                    <h3
                        class="blog-title text-[1.2rem] font-bold text-whitef1f1f1"
                    >
                        {{ $t(blog.title) }}
                    </h3>
                    <div class="blog-meta text-sm font-medium text-primary">
                        <span>{{ blog.date }}</span> |
                        <span>{{ $t(blog.author) }}</span>
                    </div>
                    <p
                        class="blog-excerpt text-whitef1f1f1/75 text-[1rem] flex-1"
                    >
                        {{ $t(blog.excerpt) }}
                    </p>
                    <button
                        id="showmore"
                        class="text-left text-blue6366f1 underline font-semibold text-sm"
                        @click="openModal(blog)"
                    >
                        {{ $t("btn_voirplus") }}
                    </button>
                </div>
            </div>
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
    <div
        v-if="showModal && selectedBlog"
        class="fixed top-0 left-0 w-screen min-h-screen z-50 flex items-center justify-center bg-black202020/10 backdrop-filter backdrop-blur-[25px] p-4"
    >
        <div class="bg-whitef1f1f1 rounded-3xl max-w-lg w-full p-6">
            <img
                class="w-full h-[150px] md:h-[300px] object-cover rounded mb-4"
                :src="selectedBlog.image"
                :alt="$t(selectedBlog.title)"
            />
            <h2 class="text-sm sm:text-xl font-bold mb-2 text-primary">
                {{ $t(selectedBlog.title) }}
            </h2>
            <p
                class="text-black202020/75 mb-4 max-h-[30vh] overflow-auto text-xs sm:text-xl"
            >
                {{ $t(selectedBlog.details) }}
            </p>
            <button
                class="text-sm font-semibold px-4 py-2 bg-redd4183d text-whitef1f1f1 rounded hover:bg-redd4183d/80"
                @click="closeModal"
            >
                Fermer
            </button>
        </div>
    </div>
</div>
</template>

<style scoped>
body.modal-open {
    overflow: hidden;
}
.blog-card {
    box-shadow: 0 6px 24px 0 rgba(80, 80, 180, 0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    animation: slide-up 0.7s cubic-bezier(0.4, 2, 0.6, 1) forwards;
}
.blog-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 12px 32px 0 rgba(80, 80, 180, 0.15);
}
.blog-link {
    text-decoration: none;
}
@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in {
    animation: fade-in 1s ease;
}
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

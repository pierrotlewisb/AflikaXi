<script setup>
import { ref, watch, onMounted, onUnmounted, nextTick, computed } from "vue";
import { sellers, articles } from "../utils/articleItems.js";
import { useI18n } from "vue-i18n";

const { locale } = useI18n();
const search = ref("");
const results = ref([]);
const searchActive = ref(false);
const langue = ref(localStorage.getItem("langue") || "FR");
const containerRef = ref(null);
const resultsList = ref(null);
const dropUp = ref(false);
const dropdownStyle = computed(() => {
    return dropUp.value
        ? { bottom: "calc(100% + 8px)", top: "auto" }
        : { top: "calc(100% + 8px)", bottom: "auto" };
});

async function updateDropdownPosition() {
    await nextTick();
    if (!containerRef.value) return;
    const containerRect = containerRef.value.getBoundingClientRect();
    const spaceBelow = window.innerHeight - containerRect.bottom;
    const spaceAbove = containerRect.top;
    dropUp.value = spaceAbove > spaceBelow;
}

function getSellerName(id) {
    const seller = sellers.find((s) => s.id === id);
    return seller ? seller.name : "🤷‍♂️";
}

function goToRecherches() {
    const q = (search.value || "").trim();
    const url = q
        ? `./recherches?query=${encodeURIComponent(q)}`
        : "./recherches";
    window.location.href = url;
}

watch(search, (newValue) => {
    const q = newValue.trim();
    if (q === "") {
        results.value = [];
        return;
    }
    const lower = q.toLowerCase();
    results.value = articles.filter((item) =>
        item.name.toLowerCase().includes(lower)
    );
    updateDropdownPosition();
});
watch(results, () => updateDropdownPosition());
watch(searchActive, (val) => {
    if (val) updateDropdownPosition();
});
watch(langue, (val) => {
    localStorage.setItem("langue", val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent("langue-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("resize", updateDropdownPosition);
    window.addEventListener("scroll", updateDropdownPosition, true);
});
onUnmounted(() => {
    window.removeEventListener("resize", updateDropdownPosition);
    window.removeEventListener("scroll", updateDropdownPosition, true);
});
</script>

<template>
    <div ref="containerRef" class="contain relative w-full max-w-[600px]">
        <div class="input w-full flex items-center justify-between rounded-3xl">
            <input
                type="text"
                class="w-full text-sm text-black202020 rounded-s-3xl p-3 bg-whitef1f1f1 border-[3px] border-solid border-primary"
                :placeholder="$t('si_text')"
                v-model="search"
                @focus="searchActive = true"
            />
            <div
                class="buttons flex items-center justify-center gap-2 p-3 bg-primary rounded-e-3xl text-whitef1f1f1"
            >
                <button id="search" @click="goToRecherches">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <path
                            fill="currentcolor"
                            d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l6.3 6.3zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14"
                        />
                    </svg>
                </button>
                <button id="searchWithImage">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <path
                            fill="currentcolor"
                            d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h14q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21zm0-2h14V5H5zm0 0V5zm2-2h10q.3 0 .45-.275t-.05-.525l-2.75-3.675q-.15-.2-.4-.2t-.4.2L11.25 16L9.4 13.525q-.15-.2-.4-.2t-.4.2l-2 2.675q-.2.25-.05.525T7 17"
                        />
                    </svg>
                </button>
            </div>
        </div>
        <div
            class="ul bg-white rounded-3xl shadow-2xl absolute z-50 w-full max-h-[50vh] overflow-y-auto text-sm flex items-start justify-start flex-col"
            ref="resultsList"
            :style="dropdownStyle"
            v-if="results.length && searchActive"
        >
            <a
                class="w-full hover:bg-whitef1f1f1/75 cursor-pointer p-2 sm:p-4 text-black202020 flex items-center gap-2"
                v-for="article in results"
                :key="article.id"
                :href="`./recherches?query=${encodeURIComponent(
                    article.name
                )}&sel=${encodeURIComponent(getSellerName(article.sellerId))}`"
            >
                <img
                    class="w-[60px] h-[60px] aspect-square object-cover rounded-[9px]"
                    v-if="article.image"
                    :src="article.image"
                    :alt="article.name"
                />
                <div class="flex items-center justify-between">
                    <span class="truncate font-medium text-black202020 text-xs">
                        {{ article.name }} <br />
                        <span class="italic text-black202020/75"
                            >({{ $t("vds") }}
                            {{ getSellerName(article.sellerId) }})</span
                        >
                    </span>
                </div>
            </a>
        </div>
    </div>
</template>

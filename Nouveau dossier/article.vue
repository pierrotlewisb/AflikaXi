<script setup>
import { Head } from '@inertiajs/vue3'
</script>

<template>

  <Head title="Aflikaxi - Articles" />

  <div id="app_articles" class="appHtml flex-col">
    <!-- Contenu de la page Articles -->
    <section data-aos="fade-up">
      <h1 class="text-2xl font-semibold mb-4">Nos articles</h1>
      <p class="text-gray-600">Découvrez les meilleurs produits locaux et artisanaux.</p>
      <!-- Ici tu pourras afficher tes articles dynamiques -->
    </section>
  </div>
</template>

<style scoped>
section {
  width: 100%;
  padding: 2rem;
}
</style>

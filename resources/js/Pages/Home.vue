<script setup>
  import LoadingPage from '../Components/LoadingPage.vue';
  import Header      from '../Components/Header.vue';
  import Acceuil     from '../Components/Acceuil.vue';
  import ArticlesApp from '../Components/ArticlesApp.vue';
  import Tarifs      from '../Components/Tarifs.vue';
  import Services    from '../Components/Services.vue';
  import About       from '../Components/About.vue';
  import Partenaires from '../Components/Partenaires.vue';
  import Stats       from '../Components/Stats.vue';
  import Footer      from '../Components/Footer.vue';
  import Cookies     from '../Components/Cookies.vue';
  import ScrollToTop from '../Components/ScrollToTop.vue';
</script>

<template>

    <div class="appHtml flex-col">
        <LoadingPage />
        <Header />
        <Acceuil />
        <ArticlesApp />
        <Tarifs />
        <Services />
        <About />
        <Partenaires />
        <Stats />
        <Footer />
        <Cookies />
        <ScrollToTop />
    </div>
</template>

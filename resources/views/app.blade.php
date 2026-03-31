<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO et Métadonnées --}}
    <meta name="description"
        content="Aflikaxi est une plateforme de marché en ligne innovante dédiée au marché africain, facilitant la vente des produits locaux et artisanaux. Elle vise à promouvoir la culture africaine, soutenir l’économie locale et offrir aux consommateurs un large choix de produits de qualité à des prix compétitifs.">
    <meta name="keywords"
        content="Aflikaxi, site web, moderne, design, expérience utilisateur, innovation, technologie, Ecommerce, Afrique, Benin">
    <meta name="theme-color" content="#A58A6D">
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph --}}
    <meta property="og:locale" content="fr-FR" />
    <meta property="og:site_name" content="Aflikaxi" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Aflikaxi" />
    <meta property="og:url" content="{{ url()->current() }}" />

    {{-- Icône et titre --}}
    <link rel="icon" href="{{ asset('images/icone.svg') }}">
    <title inertia>{{ config('app.name', 'Aflikaxi') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    {{-- Animation AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Scripts Laravel --}}
    @routes
    @vite(['resources/js/app.js','resources/css/app.css', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead

    <style>
        section {
            width: 100%;
        }
    </style>
</head>

<body class="font-sans antialiased">


        @inertia
        
    {{-- Script d’animation AOS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
          duration: 400,
          easing: 'ease-out',
          once: true
        });
    </script>
</body>

</html>
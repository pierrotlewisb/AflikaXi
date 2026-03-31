export const buyers = [
    { id: 0, name: "Fatou Ndiaye" },
    { id: 1, name: "Moussa Traoré" },
    { id: 2, name: "Aminata Diallo" },
    { id: 3, name: "Jean Kouassi" },
    { id: 4, name: "Salif Keita" },
    { id: 5, name: "Awa Diop" },
    { id: 6, name: "Binta Sow" },
    { id: 7, name: "Youssouf Camara" },
    { id: 8, name: "Mariama Bah" },
    { id: 9, name: "Ibrahim Cissé" },
]; 

export const sellers = [
    { id: 0, name: "Fatou Ndiaye" },
    { id: 1, name: "Moussa Traoré" },
    { id: 2, name: "Aminata Diallo" },
    { id: 3, name: "Jean Kouassi" },
    { id: 4, name: "Salif Keita" },
    { id: 5, name: "Awa Diop" },
    { id: 6, name: "Binta Sow" },
    { id: 7, name: "Youssouf Camara" },
    { id: 8, name: "Mariama Bah" },
    { id: 9, name: "Ibrahim Cissé" },
];

export const categories = [
    { id: 0,  name: "catg_one" },
    { id: 1,  name: "catg_two" },
    { id: 2,  name: "catg_three" },
    { id: 3,  name: "catg_four" },
    { id: 4,  name: "catg_five" },
    { id: 5,  name: "catg_six" },
    { id: 6,  name: "catg_seven" },
    { id: 7,  name: "catg_eight" },
    { id: 8,  name: "catg_nine" },
    { id: 9,  name: "catg_ten" },
    { id: 10, name: "catg_eleven" },
];

export const articles = [
    {
        id: 0,
        name: "Smartphone Android",
        category: 1,
        price: 100000,
        reduc: 10,
        sellerId: 0,
        rating: 4.5,
        image:
            "https://images.unsplash.com/photo-1707438095940-1eee18e85400?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8U21hcnRwaG9uZSUyMGFuZHJvaWR8ZW58MHx8MHx8fDA%3D",
        details:
            "Smartphone performant avec écran HD, grande autonomie et appareil photo de qualité. Idéal pour rester connecté partout.",
        stock_dispo: 34,
    },
    {
        id: 1,
        name: "Robe en Wax",
        category: 2,
        price: 12000,
        reduc: 0,
        sellerId: 1,
        rating: 4.2,
        image:
            "https://images.unsplash.com/photo-1583333001978-8c57d752ce5b?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Um9iZSUyMGVuJTIwd2F4fGVufDB8fDB8fHww",
        details:
            "Robe traditionnelle en tissu wax coloré, confectionnée à la main. Parfaite pour toutes les occasions.",
        stock_dispo: 0,
    },
    {
        id: 2,
        name: "Canapé en rotin",
        category: 3,
        price: 25000,
        reduc: 0,
        sellerId: 2,
        rating: 4.7,
        image:
            "https://images.unsplash.com/photo-1600369672799-8d083faa375a?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Q2FuYXAlQzMlQTklMjBlbiUyMHJvdGlufGVufDB8fDB8fHww",
        details:
            "Canapé artisanal en rotin, confortable et élégant, idéal pour un salon chaleureux et naturel.",
        stock_dispo: 12,
    },
    {
        id: 3,
        name: "Ballon de football",
        category: 4,
        price: 2000,
        reduc: 0,
        sellerId: 3,
        rating: 4.0,
        image:
            "https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8QmFsbG9uJTIwZGUlMjBmb290fGVufDB8fDB8fHww",
        details:
            "Ballon de football résistant, adapté à tous les terrains. Parfait pour les matchs entre amis ou en club.",
        stock_dispo: 57,
    },
    {
        id: 4,
        name: "Casque Bluetooth",
        category: 1,
        price: 9500,
        reduc: 0,
        sellerId: 4,
        rating: 4.3,
        image:
            "https://images.unsplash.com/photo-1628329567705-f8f7150c3cff?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2FzcXVlJTIwYmx1ZXRvb3RofGVufDB8fDB8fHww",
        details:
            "Casque sans fil avec réduction de bruit, autonomie longue durée et son haute fidélité.",
        stock_dispo: 8,
    },
    {
        id: 5,
        name: "Sac à main cuir",
        category: 2,
        price: 15000,
        reduc: 20,
        sellerId: 5,
        rating: 4.1,
        image:
            "https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8U2FjJTIwJUMzJUEwJTIwbWFpbnxlbnwwfHwwfHx8MA%3D%3D",
        details:
            "Sac à main en cuir véritable, élégant et pratique, avec plusieurs compartiments de rangement.",
        stock_dispo: 26,
    },
    {
        id: 6,
        name: "Lampe artisanale",
        category: 3,
        price: 4000,
        reduc: 20,
        sellerId: 6,
        rating: 4.6,
        image:
            "https://images.unsplash.com/photo-1632834633367-2ff46faed165?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8bGFtcGUlMjBhcnRpc2FuYWxlfGVufDB8fDB8fHww",
        details:
            "Lampe artisanale fabriquée à la main, idéale pour une ambiance chaleureuse et originale.",
        stock_dispo: 15,
    },
    {
        id: 7,
        name: "Raquette de tennis",
        category: 4,
        price: 7000,
        reduc: 20,
        sellerId: 7,
        rating: 3.9,
        image:
            "https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8UmFxdWV0dGUlMjBkZSUyMHRlbm5pc3xlbnwwfHwwfHx8MA%3D%3D",
        details:
            "Raquette légère et maniable, parfaite pour les joueurs débutants comme confirmés.",
        stock_dispo: 3,
    },
    {
        id: 8,
        name: "Montre connectée",
        category: 1,
        price: 20000,
        reduc: 0,
        sellerId: 8,
        rating: 4.8,
        image:
            "https://images.unsplash.com/photo-1579811216948-6f57c19376a5?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8bW9udHJlJTIwYXBwbGV8ZW58MHx8MHx8fDA%3D",
        details:
            "Montre connectée avec suivi d’activité, notifications et design moderne. Compatible iOS et Android.",
        stock_dispo: 44,
    },
    {
        id: 9,
        name: "Chemise traditionnelle",
        category: 2,
        price: 9000,
        reduc: 0,
        sellerId: 9,
        rating: 4.0,
        image:
            "https://images.unsplash.com/photo-1560412519-97f275053acb?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hlbWlzZSUyMHRyYWRpdGlvbm5lbGxlfGVufDB8fDB8fHww",
        details:
            "Chemise traditionnelle africaine, confortable et élégante, idéale pour les cérémonies et fêtes.",
        stock_dispo: 0,
    },
    {
        id: 10,
        name: "Tapis berbère",
        category: 3,
        price: 18000,
        reduc: 0,
        sellerId: 0,
        rating: 4.9,
        image:
            "https://plus.unsplash.com/premium_photo-1725295198184-5dde96badeba?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8VGFwaXMlMjBiZXJiJUMzJUE4cmV8ZW58MHx8MHx8fDA%3D",
        details:
            "Tapis berbère tissé à la main, motifs uniques et matériaux naturels pour une déco authentique.",
        stock_dispo: 7,
    },
    {
        id: 11,
        name: "Vélo tout terrain",
        category: 4,
        price: 35000,
        reduc: 0,
        sellerId: 1,
        rating: 4.4,
        image:
            "https://images.unsplash.com/photo-1534150034764-046bf225d3fa?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8VnR0fGVufDB8fDB8fHww",
        details:
            "Vélo robuste adapté à tous les terrains, idéal pour les balades et randonnées sportives.",
        stock_dispo: 22,
    },
    {
        id: 12,
        name: "Tablette tactile",
        category: 1,
        price: 22000,
        reduc: 15,
        sellerId: 2,
        rating: 4.2,
        image:
            "https://images.unsplash.com/photo-1648737966636-2fc3a5fffc8a?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDF8MHxzZWFyY2h8MXx8VGFibGV0dGV8ZW58MHx8MHx8fDA%3D",
        details:
            "Tablette tactile rapide et légère, idéale pour le travail, les études ou le divertissement.",
        stock_dispo: 19,
    },
    {
        id: 13,
        name: "Boubou africain",
        category: 2,
        price: 8000,
        reduc: 45,
        sellerId: 3,
        rating: 4.1,
        image:
            "https://images.unsplash.com/photo-1660695828374-4ff51ac9df5d?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mjd8fGhhYml0JTIwYWZyaWNhaW4lMjBob21tZXxlbnwwfHwwfHx8MA%3D%3D",
        details:
            "Boubou africain traditionnel, tissu léger et motifs colorés, parfait pour l’été.",
        stock_dispo: 60,
    },
    {
        id: 14,
        name: "Coussin décoratif",
        category: 3,
        price: 3000,
        reduc: 45,
        sellerId: 4,
        rating: 3.8,
        image:
            "https://images.unsplash.com/photo-1673201102066-b0599d45002b?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Q291c3NpbiUyMGQlQzMlQTljb3JhdGlmfGVufDB8fDB8fHww",
        details:
            "Coussin décoratif doux et coloré, idéal pour apporter une touche d’originalité à votre intérieur.",
        stock_dispo: 5,
    },
    {
        id: 15,
        name: "Smartphone Android",
        category: 1,
        price: 105000,
        reduc: 5,
        sellerId: 5,
        rating: 4.6,
        image:
            "https://images.unsplash.com/photo-1707438095940-1eee18e85400?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8U21hcnRwaG9uZSUyMGFuZHJvaWR8ZW58MHx8MHx8fDA%3D",
        details:
            "Version améliorée du smartphone Android, avec plus de mémoire et une meilleure autonomie.",
        stock_dispo: 2,
    },
    {
        id: 16,
        name: "Robe en Wax",
        category: 2,
        price: 11000,
        reduc: 0,
        sellerId: 6,
        rating: 4.0,
        image:
            "https://images.unsplash.com/photo-1583333001978-8c57d752ce5b?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Um9iZSUyMGVuJTIwd2F4fGVufDB8fDB8fHww",
        details:
            "Robe wax moderne, coupe élégante et finitions soignées, idéale pour vos sorties.",
        stock_dispo: 11,
    },
    {
        id: 17,
        name: "Vélo tout terrain",
        category: 4,
        price: 15000,
        reduc: 0,
        sellerId: 7,
        rating: 4.3,
        image:
            "https://images.unsplash.com/photo-1534150034764-046bf225d3fa?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8VnR0fGVufDB8fDB8fHww",
        details:
            "Vélo tout terrain léger, parfait pour les déplacements urbains et les loisirs.",
        stock_dispo: 9,
    },
    {
        id: 18,
        name: "Tablette tactile",
        category: 1,
        price: 20000,
        reduc: 0,
        sellerId: 8,
        rating: 4.2,
        image:
            "https://images.unsplash.com/photo-1648737966636-2fc3a5fffc8a?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDF8MHxzZWFyY2h8MXx8VGFibGV0dGV8ZW58MHx8MHx8fDA%3D",
        details:
            "Tablette tactile avec écran haute résolution, idéale pour regarder des vidéos et naviguer sur internet.",
        stock_dispo: 30,
    },
    {
        id: 19,
        name: "Chargeur solaire pliable",
        category: 1,
        price: 30000,
        reduc: 0,
        sellerId: 2,
        rating: 4.2,
        image:
            "https://plus.unsplash.com/premium_photo-1678865184075-b635d6eeec78?w=1000&auto=format&fit=crop&q=60",
        details:
            "Chargeur solaire portable et pliable, idéal pour charger smartphone et petits appareils lors de déplacements ou en extérieur.",
        stock_dispo: 14,
    },
    {
        id: 20,
        name: "Riz",
        category: 5,
        price: 450,
        reduc: 0,
        sellerId: 3,
        rating: 4.0,
        image:
            "https://images.unsplash.com/photo-1586201375761-83865001e31c?w=1000&auto=format&fit=crop&q=60",
        details:
            "Du riz de qualité supérieure, cultivé localement, parfait pour vos plats traditionnels et recettes du quotidien.",
        stock_dispo: 120,
    },
    {
        id: 21,
        name: "Écharpe en soie",
        category: 2,
        price: 5000,
        reduc: 0,
        sellerId: 4,
        rating: 4.3,
        image:
            "https://images.unsplash.com/photo-1609803384069-19f3e5a70e75?w=1000&auto=format&fit=crop&q=60",
        details:
            "Écharpe en soie naturelle, couleurs vives et finition soignée. Parfaite pour compléter une tenue élégante.",
        stock_dispo: 18,
    },
    {
        id: 22,
        name: "Jeu de stratégie africain",
        category: 8,
        price: 1500,
        reduc: 0,
        sellerId: 5,
        rating: 4.5,
        image:
            "https://plus.unsplash.com/premium_photo-1718879381602-9a02c5ab08d9?w=1000&auto=format&fit=crop&q=60",
        details:
            "Jeu de société traditionnel revisité, fabriqué artisanalement. Idéal pour les soirées en famille ou entre amis.",
        stock_dispo: 6,
    },
    {
        id: 23,
        name: "Kit couture artisanal",
        category: 6,
        price: 12000,
        reduc: 5,
        sellerId: 6,
        rating: 4.1,
        image:
            "https://images.unsplash.com/photo-1746737198844-b9c9f4189352?w=1000&auto=format&fit=crop&q=60",
        details:
            "Petit kit de couture avec outils de qualité et tissus locaux, pratique pour retouches et créations rapides.",
        stock_dispo: 13,
    },
    {
        id: 24,
        name: "Peinture murale décorative",
        category: 6,
        price: 5000,
        reduc: 5,
        sellerId: 7,
        rating: 4.6,
        image:
            "https://images.unsplash.com/photo-1632267071031-1cda764f851f?w=1000&auto=format&fit=crop&q=60",
        details:
            "Peinture murale artisanale aux pigments naturels, motifs inspirés de l'art local pour une décoration unique.",
        stock_dispo: 29,
    },
    {
        id: 25,
        name: "Enceinte Bluetooth étanche",
        category: 1,
        price: 13000,
        reduc: 5,
        sellerId: 8,
        rating: 4.4,
        image:
            "https://images.unsplash.com/photo-1518671678551-911467efe539?w=1000&auto=format&fit=crop&q=60",
        details:
            "Enceinte portable résistante à l'eau, excellente autonomie et son puissant pour ambiances intérieures ou extérieures.",
        stock_dispo: 50,
    },
    {
        id: 26,
        name: "Tabouret en bois sculpté",
        category: 6,
        price: 6500,
        reduc: 0,
        sellerId: 9,
        rating: 4.7,
        image:
            "https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=1000&auto=format&fit=crop&q=60",
        details:
            "Tabouret artisanal en bois massif, sculpté à la main, parfait comme siège d'appoint ou élément décoratif.",
        stock_dispo: 4,
    },
    {
        id: 27,
        name: "Mercedes Benz Classe G",
        category: 7,
        price: 7500000,
        reduc: 5,
        sellerId: 0,
        rating: 4.8,
        image:
            "https://images.unsplash.com/photo-1680385185503-d042d97b5bb9?w=1000&auto=format&fit=crop&q=60",
        details:
            "Véhicule de luxe tout-terrain, alliant performance, confort et design emblématique. Idéal pour les amateurs de conduite haut de gamme.",
        stock_dispo: 1,
    },
    {
        id: 28,
        name: "Couche bébé bio",
        category: 9,
        price: 800,
        reduc: 0,
        sellerId: 2,
        rating: 4.5,
        image:
            "https://images.unsplash.com/photo-1504151806752-5b3af8e39e4e?w=1000&auto=format&fit=crop&q=60",
        details:
            "Couches écologiques et biodégradables, conçues pour le confort et la sécurité de la peau délicate des bébés.",
        stock_dispo: 75,
    },
    {
        id: 29,
        name: 'Fond de teint',
        category: 2,
        price: 2000,
        reduc: 0,
        sellerId: 4,
        rating: 3.5,
        image: 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400',
        details: "",
        stock_dispo: 100,
    },
    {
        id: 30,
        name: 'Parfum',
        category: 2,
        price: 5000,
        reduc: 0,
        sellerId: 6,
        rating: 4.5,
        image: 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=400',
        details: "",
        stock_dispo: 100,
    }
];
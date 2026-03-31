import { createRouter, createWebHistory } from 'vue-router';
import App                                from '../App.vue';
import Articles                           from '../Articles.vue';
import Contact                            from '../Contact.vue';
import Recherches                         from '../Recherches.vue';
import Blog                               from '../Blog.vue';
import Legales                            from '../Legales.vue';
import Login                              from '../Login.vue';
import Register                           from '../Register.vue';
import ForgotMdp                          from '../ForgotMdp.vue';
import Panier                             from '../Panier.vue';
// Compte User
import User                               from '../User.vue';
import BlogUser                           from '../BlogUser.vue';
import ContactUser                        from '../ContactUser.vue';
import LegalesUser                        from '../LegalesUser.vue';
import PanierUser                         from '../PanierUser.vue';
import ArticlesUser                       from '../ArticlesUser.vue';
import RecherchesUser                     from '../RecherchesUser.vue';
import FinAb                              from '../FinAb.vue';
import ServicesLivraison                  from '../ServicesLivraison.vue';
import DevenirPartenaire                  from '../DevenirPartenaire.vue';
import Profil                             from '../Profil.vue';
import MesCommandes                       from '../MesCommandes.vue';
import MesVentes                          from '../MesVentes.vue';
import MesArticles                        from '../MesArticles.vue';

const routes = [
    {
        path: '/',
        name: 'App',
        component: App
    },
    {
        path: '/articles.html',
        name: 'Articles',
        component: Articles
    },
    {
        path: '/contact.html',
        name: 'Contact',
        component: Contact
    },
    {
        path: '/recherches.html',
        name: 'Recherches',
        component: Recherches
    },
    {
        path: '/blog.html',
        name: 'Blog',
        component: Blog
    },
    {
        path: '/legales.html',
        name: 'Legales',
        component: Legales
    },
    {
        path: '/login.html',
        name: 'Login',
        component: Login
    },
    {
        path: '/register.html',
        name: 'Register',
        component: Register
    },
    {
        path: '/mot-de-passe-oublie.html',
        name: 'ForgotMdp',
        component: ForgotMdp
    },
    {
        path: '/panier.html',
        name: 'Panier',
        component: Panier
    },
    // Compte User
    {
        path: '/user/index.html',
        name: 'User',
        component: User
    },
    {
        path: '/user/blog.html',
        name: 'BlogUser',
        component: BlogUser
    },
    {
        path: '/user/contact.html',
        name: 'ContactUser',
        component: ContactUser
    },
    {
        path: '/user/legales.html',
        name: 'LegalesUser',
        component: LegalesUser
    },
    {
        path: '/user/panier.html',
        name: 'PanierUser',
        component: PanierUser
    },
    {
        path: '/user/articles.html',
        name: 'ArticlesUser',
        component: ArticlesUser
    },
    {
        path: '/user/recherches.html',
        name: 'RecherchesUser',
        component: RecherchesUser
    },
    {
        path: '/user/fin-abonnement.html',
        name: 'FinAb',
        component: FinAb
    },
    {
        path: '/services-livraison.html',
        name: 'ServicesLivraison',
        component: ServicesLivraison
    },
    {
        path: '/devenir-partenaire.html',
        name: 'DevenirPartenaire',
        component: DevenirPartenaire
    },
    {
        path: '/profil.html',
        name: 'Profil',
        component: Profil
    },
    {
        path: '/mes-commandes.html',
        name: 'MesCommandes',
        component: MesCommandes
    },
    {
        path: '/mes-ventes.html',
        name: 'MesVentes',
        component: MesVentes
    },
    {
        path: '/mes-articles.html',
        name: 'MesArticles',
        component: MesArticles
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;
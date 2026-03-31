import { createApp } from "vue";
import trade from "../utils/trade";
import App from "./App.vue";
import router from "./router/index";
import Articles from "./Articles.vue";
import Blog from "./Blog.vue";
import Contact from "./Contact.vue";
import Recherches from "./Recherches.vue";
import Legales from "./Legales.vue";
import Login from "./Login.vue";
import Register from "./Register.vue";
import ForgotMdp from "./ForgotMdp.vue";
import Panier from "./Panier.vue";
// Compte User
import User from "./User.vue";
import BlogUser from "./BlogUser.vue";
import ContactUser from "./ContactUser.vue";
import LegalesUser from "./LegalesUser.vue";
import PanierUser from "./PanierUser.vue";
import ArticlesUser from "./ArticlesUser.vue";
import RecherchesUser from "./RecherchesUser.vue";
import FinAb from "./FinAb.vue";
import ServicesLivraison from "./ServicesLivraison.vue";
import DevenirPartenaire from "./DevenirPartenaire.vue";
import Profil from "./Profil.vue";
import MesCommandes from "./MesCommandes.vue";
import MesVentes from "./MesVentes.vue";
import MesArticles from "./MesArticles.vue";

import "./assets/style.css";

const app = createApp(App);
app.use(router);
app.use(trade);
app.mount("#app");

const app_articles = createApp(Articles);
app_articles.use(router);
app_articles.use(trade);
app_articles.mount("#app_articles");

const app_blog = createApp(Blog);
app_blog.use(router);
app_blog.use(trade);
app_blog.mount("#app_blog");

const app_contact = createApp(Contact);
app_contact.use(router);
app_contact.use(trade);
app_contact.mount("#app_contact");

const app_recherches = createApp(Recherches);
app_recherches.use(router);
app_recherches.use(trade);
app_recherches.mount("#app_recherches");

const app_legales = createApp(Legales);
app_legales.use(router);
app_legales.use(trade);
app_legales.mount("#app_legales");

const app_login = createApp(Login);
app_login.use(router);
app_login.use(trade);
app_login.mount("#app_login");

const app_register = createApp(Register);
app_register.use(router);
app_register.use(trade);
app_register.mount("#app_register");

const app_forgot_mdp = createApp(ForgotMdp);
app_forgot_mdp.use(router);
app_forgot_mdp.use(trade);
app_forgot_mdp.mount("#app_fmdp");

const app_panier = createApp(Panier);
app_panier.use(router);
app_panier.use(trade);
app_panier.mount("#app_panier");

// Compte User
const app_user = createApp(User);
app_user.use(router);
app_user.use(trade);
app_user.mount("#app_user");

const app_blog_user = createApp(BlogUser);
app_blog_user.use(router);
app_blog_user.use(trade);
app_blog_user.mount("#app_blog_user");

const app_contact_user = createApp(ContactUser);
app_contact_user.use(router);
app_contact_user.use(trade);
app_contact_user.mount("#app_contact_user");

const app_legales_user = createApp(LegalesUser);
app_legales_user.use(router);
app_legales_user.use(trade);
app_legales_user.mount("#app_legales_user");

const app_panier_user = createApp(PanierUser);
app_panier_user.use(router);
app_panier_user.use(trade);
app_panier_user.mount("#app_panier_user");

const app_articles_user = createApp(ArticlesUser);
app_articles_user.use(router);
app_articles_user.use(trade);
app_articles_user.mount("#app_articles_user");

const app_recherches_user = createApp(RecherchesUser);
app_recherches_user.use(router);
app_recherches_user.use(trade);
app_recherches_user.mount("#app_recherches_user");

const app_finab = createApp(FinAb);
app_finab.use(router);
app_finab.use(trade);
app_finab.mount("#app_finab");

const app_services_livraison = createApp(ServicesLivraison);
app_services_livraison.use(router);
app_services_livraison.use(trade);
app_services_livraison.mount("#app_services_livraison");

const app_devenir_partenaire = createApp(DevenirPartenaire);
app_devenir_partenaire.use(router);
app_devenir_partenaire.use(trade);
app_devenir_partenaire.mount("#app_devenir_partenaire");

const app_profil = createApp(Profil);
app_profil.use(router);
app_profil.use(trade);
app_profil.mount("#app_profil");

const app_mes_commandes = createApp(MesCommandes);
app_mes_commandes.use(router);
app_mes_commandes.use(trade);
app_mes_commandes.mount("#app_mes_commandes");

const app_mes_ventes = createApp(MesVentes);
app_mes_ventes.use(router);
app_mes_ventes.use(trade);
app_mes_ventes.mount("#app_mes_ventes");

const app_mes_articles = createApp(MesArticles);
app_mes_articles.use(router);
app_mes_articles.use(trade);
app_mes_articles.mount("#app_mes_articles");

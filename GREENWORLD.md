# Boutique Green World sur Bagisto 2.5

Ce projet est Bagisto 2.5 (la partie « serveur » : produits, stock, commandes, clients, administration)
avec, par-dessus, l'interface Green World que vous avez vue (modèle Hexashop, noir et vert).

Rien n'a été supprimé de Bagisto. Tout ce qui est nouveau tient dans trois endroits :

| Endroit | Rôle |
|---|---|
| `packages/GreenWorld/Storefront/` | Le paquet : pages de la boutique (vues), page « Boutique », réglages dans l'administration, commande d'installation, catalogue de départ |
| `public/themes/shop/greenworld/` | Le thème : styles, scripts, logo et **images à remplacer** |
| `config/themes.php`, `bootstrap/providers.php`, `composer.json`, `.env.example` | 4 petites lignes ajoutées pour déclarer le thème et le paquet |

## 1. Ce dont vous avez besoin

- PHP 8.4 ou plus, avec les extensions `intl`, `mbstring`, `curl`, `openssl`, `pdo_mysql`, `calendar` (celles que Bagisto 2.5 demande déjà)
- Composer 2
- MySQL ou MariaDB
- Pas besoin de Node ni de `npm` : le thème n'a aucune étape de compilation.

## 2. Installation

```bash
cd bagisto-2.5
cp .env.example .env
```

Ouvrez `.env` et renseignez au minimum :

```
APP_URL=http://localhost:8000
DB_DATABASE=greenworld
DB_USERNAME=...
DB_PASSWORD=...
```

(`APP_NAME`, la langue française, la devise FCFA (code `XOF`) et le fuseau `Africa/Lome` sont déjà réglés dans `.env.example`.)

Créez la base vide `greenworld`, puis :

```bash
composer install
php artisan bagisto:install
php artisan greenworld:install
php artisan serve
```

- `bagisto:install` crée les tables, le compte administrateur et la boutique. Il pose quelques questions : gardez la langue **fr** et la devise **XOF**.
- `greenworld:install` active le thème Green World, règle le paiement et la livraison, crée la page « À propos » et ajoute les 3 catégories et 11 produits de départ. Vous pouvez le relancer sans risque : il ne touche jamais à ce que vous avez déjà modifié.
- Si les images envoyées depuis l'administration ne s'affichent pas : `php artisan storage:link`.

La boutique est sur `http://localhost:8000`, l'administration sur `http://localhost:8000/admin`.

## 3. L'administration (déjà fournie par Bagisto)

Bagisto contient un panneau d'administration complet : je ne l'ai pas réécrit, je l'ai branché sur votre boutique.

Connexion par défaut : `admin@example.com` / `admin123`. **Changez ce mot de passe tout de suite** (en haut à droite, « Mon compte »).

| Je veux… | Où aller |
|---|---|
| Mettre le prix et activer un produit | Catalogue → Produits → le produit. Renseignez le prix, la quantité en stock, ajoutez les photos, puis activez-le |
| Ajouter une catégorie | Catalogue → Catégories |
| Voir et traiter les commandes | Ventes → Commandes |
| Voir les clients | Clients |
| Changer téléphone, WhatsApp, e-mail, adresse, horaires, réseaux sociaux, textes de l'accueil | **Configuration → Green World** |
| Modifier la page « À propos » | Contenu → Pages |
| Modifier les moyens de paiement ou la livraison | Configuration → Ventes |
| Créer un code promo | Marketing → Promotions → Règles du panier |

Important : les 11 produits de départ sont créés **sans prix** et donc **inactifs** (invisibles dans la boutique). Je ne connais pas vos prix et je ne veux pas en inventer. Ils apparaissent dès que vous mettez un prix et activez le produit. Vous pouvez aussi modifier `packages/GreenWorld/Storefront/src/Data/catalogue.json` (champ `price`, `quantity`) avant de lancer `php artisan greenworld:install`.

## 4. Les images à remplacer

Les images du thème sont des repères gris à remplacer par vos photos, **avec le même nom de fichier**, dans `public/themes/shop/greenworld/images/` :

| Fichier | Où il apparaît |
|---|---|
| `banniere-accueil.jpg` | Grande bannière de l'accueil |
| `categorie-boissons.jpg`, `categorie-vitamines.jpg`, `categorie-soins.jpg` | Tuiles de l'accueil. Si une catégorie a son propre logo dans l'administration, c'est lui qui est utilisé |
| `categorie-autres.jpg` | Tuile « Tous les produits » |
| `decouverte-01.jpg`, `decouverte-02.jpg` | Section de présentation de l'accueil |
| `entete-produits.jpg`, `entete-a-propos.jpg` | Fond des titres de pages (choisir des photos sombres, le titre est en blanc) |
| `logo.png`, `white-logo.png` | Logos de l'en-tête et du pied de page |

Les photos des produits ne sont **pas** dans ce dossier : elles se téléversent produit par produit dans l'administration.

## 5. Ce que fait la boutique

- Accueil, catalogue avec tri et pagination, catégories, recherche, fiche produit avec galerie.
- Panier avec changement de quantité et code promo.
- Commande en une page (coordonnées → livraison → paiement → confirmation), avec ou sans compte.
- Paiement à la livraison, et « Mobile money ou virement » (voir plus bas).
- Compte client : inscription, connexion, mot de passe oublié, commandes, adresses, profil.
- Page contact (le message arrive par e-mail), bouton WhatsApp, lettre d'information.

Volontairement désactivés, car ils n'ont pas été redessinés : comparateur, liste de souhaits, avis clients. Les produits « configurables » (tailles, couleurs…) ne sont pas gérés : la fiche invite à vous contacter. Les produits simples fonctionnent complètement.

### Le mobile money

« Mobile money ou virement » est un paiement **manuel** : le client commande, vous lui envoyez le numéro à payer (texte modifiable dans Configuration → Ventes → Moyens de paiement), et vous passez la commande en « traitement » quand le paiement est arrivé. Un paiement automatique par Mixx by Yas ou Flooz demande un contrat avec un agrégateur (par exemple PayDunya ou CinetPay) et un module dédié : ce n'est pas inclus.

## 6. L'envoi d'e-mails

Pour que la confirmation de commande, la page contact et « mot de passe oublié » envoient de vrais e-mails, renseignez `MAIL_*` dans `.env`. Sans cela, les e-mails ne partent pas (la boutique, elle, fonctionne).

## 7. Ce qui a été vérifié, et ce qui ne l'a pas été

À lire avant de vous lancer :

- Les fichiers PHP passent la vérification de syntaxe, la structure de chaque page (Blade) a été contrôlée, et le JavaScript (catalogue, panier, code promo, commande en 3 étapes, erreurs de formulaire) a été testé dans un vrai navigateur.
- **Ces tests utilisent une fausse API** qui répond comme Bagisto, d'après la lecture de son code. Je n'ai pas pu installer Bagisto ici (pas de PHP 8.4, ni de Composer, ni de base de données). Le projet n'a donc **jamais tourné de bout en bout**.
- Il peut rester une erreur de détail à la première exécution. Faites ce parcours de contrôle, il couvre tout ce que j'ai écrit :
  1. L'accueil s'affiche avec le logo, et `/admin` s'ouvre.
  2. Dans l'administration, donnez un prix à un produit, ajoutez une photo, activez-le.
  3. Le produit apparaît sur l'accueil, dans sa catégorie et dans `/boutique`.
  4. Ouvrez sa fiche et ajoutez-le au panier (le compteur du panier monte).
  5. Dans le panier : changez la quantité, retirez-le, ajoutez-le à nouveau.
  6. Passez la commande jusqu'au bout, en « Paiement à la livraison ».
  7. La commande apparaît dans Ventes → Commandes.
  8. Créez un compte client, retrouvez la commande dans « Mes commandes », ajoutez une adresse.
  9. Configuration → Green World : changez le téléphone, il change dans le pied de page.
- Si l'une de ces étapes échoue, envoyez-moi le message d'erreur (dans `storage/logs/laravel.log` ou dans la console du navigateur) et je corrige.

## 8. Droits et marque

Le site utilise le nom et le logo Green World, avec la mention « revendeur indépendant » et « ce site n'est pas le site officiel de la marque ». Assurez-vous d'avoir l'autorisation de la marque (ou de votre référent) pour les utiliser. Les textes des produits ne contiennent volontairement aucune promesse de santé.

## 9. Gérer le projet avec Git

Le dossier `resources/themes/` est ignoré par Git dans Bagisto. Cela ne concerne pas ce thème : ses pages sont dans `packages/GreenWorld/Storefront/` et ses fichiers dans `public/themes/shop/greenworld/`, qui sont suivis normalement.

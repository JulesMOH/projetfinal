# Bloc 2 - Back-office Wakdo

Partie serveur : un back-office PHP pour le staff (cuisine + comptoir) qui
expose aussi une petite API JSON consommee par la borne (bloc 1).

PHP 8 + PDO MySQL + bcrypt + sessions. POO avec une classe abstraite mere
(`Modele`) et 3 entites concretes.

## Architecture du dossier

```
bloc2-backend/
├─ schema.sql         la base : 4 tables + 9 plats seed + 3 comptes seed
├─ .env.example
├─ noyau/             les classes du modele
│  ├─ Bdd.php         singleton PDO + helper req()
│  ├─ Modele.php      classe abstraite mere (lister / parId / effacer)
│  ├─ Plat.php        un element de la carte (extends Modele)
│  ├─ Commande.php    une commande client + cycle d'etat (extends Modele)
│  └─ Operateur.php   un compte staff + bcrypt (extends Modele)
├─ service/           les endpoints JSON (consommes par la borne)
│  ├─ menu.php
│  └─ commander.php
├─ ecran/             les pages HTML du back-office
│  ├─ connexion.php
│  ├─ deconnexion.php
│  ├─ bord.php
│  ├─ cuisine.php
│  └─ comptoir.php
└─ static/
   └─ interne.css     style des ecrans staff
```

## Le modele

`Modele` est une classe abstraite mere qui regroupe les operations vraiment
communes : `lister()` (tout), `parId($id)` (une ligne) et `effacer()` (delete).
Chaque enfant definit son nom de table dans la constante `TABLE`.

La methode de save je l'ai laissee abstraite (`garder()`) parce que les colonnes
ne sont jamais les memes - chaque enfant ecrit son propre INSERT/UPDATE. C'est
plus simple a lire que de faire un truc generique avec `array_keys()`.

Les 3 entites :
- `Plat` : un produit de la carte + `parRubrique()`
- `Commande` : un ticket client + `pourCuisine()` / `pourComptoir()` /
  `avancer($vers)` / `poserLigne()`
- `Operateur` : un compte staff + `authentifier($pseudo, $mdp)` + bcrypt
  (hash automatique au `garder()` si le secret est en clair)

## Cycle d'une commande

```
arrivee  -> lancement  -> pret  -> cloturee
   ^           ^            ^         ^
   |           |            |         |
 borne     cuisine     cuisine    comptoir
            clique      clique     clique
```

Quand la commande passe a `cloturee` on stamp `soldee_le = NOW()` dans la meme
requete.

## Securite

- mots de passe en bcrypt (10 rounds via `password_hash`)
- prepared statements partout (placeholders `?` PDO)
- sessions avec cookies `httpOnly + sameSite=Lax`
- `session_regenerate_id(true)` apres connexion (anti session fixation)
- controle de role a chaque page staff (admin / cuisine / comptoir)
- separation routes publiques (`/service/`) et privees (`/staff/`)
- `service/commander.php` enregistre la commande + ses lignes dans une
  **transaction** (sinon en cas de plantage on aurait une commande vide en base)

## Routes

### Service JSON (consomme par la borne)
- `GET /service/menu.php` (option `?rubrique=menus`)
- `POST /service/commander.php` (body JSON `{numero, formule, total, lignes:[...]}`)

### Ecrans staff (avec session)
- `GET  /ecran/connexion.php` / `POST` du formulaire
- `GET  /ecran/deconnexion.php`
- `GET  /ecran/bord.php`
- `GET  /ecran/cuisine.php` / `POST` pour avancer une commande
- `GET  /ecran/comptoir.php` / `POST` pour remettre une commande

(en prod ces routes sont accessibles via `/staff/...` grace au rewrite nginx)

## Lancer en local (sans Docker)

```bash
mysql -u root -p < schema.sql
cp .env.example .env       # remplir les vars
php -S localhost:8000 -t .
```

Puis : http://localhost:8000/ecran/connexion.php

## Comptes de demo

| Pseudonyme | Mot de passe | Role     |
| ---------- | ------------ | -------- |
| admin      | wakdo123     | admin    |
| cuisine    | wakdo123     | cuisine  |
| comptoir   | wakdo123     | comptoir |

## A finir si j'ai le temps

- un ecran historique des commandes du jour
- 1 ou 2 tests PHPUnit sur Operateur::authentifier et Commande::avancer
- ajouter un CSRF token sur les forms POST des ecrans cuisine/comptoir

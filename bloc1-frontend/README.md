# Bloc 1 - Borne client

L'interface de la borne tactile : c'est l'ecran sur lequel les clients passent
leur commande. HTML + CSS + JavaScript vanilla (sans framework). Le catalogue
est dans `data/` (json + images).

## Parcours

1. ecran d'accueil : sur place ou a emporter
2. ecran principal : menu sur la gauche, fiches plats au centre, recap en bas
3. si "menus" : ouverture d'une fenetre de composition (burger + accompagnement
   + boisson + sauce facultative, option grande taille +0,50 €)
4. sinon : ajout direct au plateau
5. plateau modifiable (retirer une ligne)
6. validation : saisir un numero d'appel (1 a 999)
7. ticket : numero, mode, detail, total, temps d'attente

## Organisation

```
bloc1-frontend/
├─ index.html      tout l'arbre des ecrans
├─ css/style.css   le style
├─ js/app.js       toute la logique (chargement menu, plateau, envoi commande)
└─ data/
   ├─ categories.json
   ├─ produits.json
   └─ images/      les visuels des plats
```

## Lien avec le bloc 2

A la validation, la borne envoie un POST JSON sur `/service/commander.php` (le
service du bloc 2). Si l'API n'est pas joignable (test sans bdd), le ticket
s'affiche quand meme pour pas bloquer la demo.

## Lancer en local (sans bloc 2)

```bash
python -m http.server 8080
```

Puis : http://localhost:8080/

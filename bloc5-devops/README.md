# Bloc 5 - DevOps

La mise en prod du projet : tout conteneurise avec Docker Compose + un pipeline
CI sur GitHub Actions.

## Schema

```
            navigateur client
                  |
                  v  :80
          +----------------+
          |  proxy (nginx) |  reverse proxy + sert la borne (bloc 1)
          +-------+--------+
                  |
                  v  :9000 (fastcgi)
          +----------------+
          |  back (PHP-FPM)|  back-office + service json (bloc 2)
          +-------+--------+
                  |
                  v  :3306
          +----------------+
          | bdd (MySQL 8)  |  volume compteur_data
          +----------------+
```

Reseau Docker dedie : `compteur_net`. Un seul port expose sur l'hote (80).

## Les routes nginx

- `/`             -> la borne (fichiers statiques)
- `/service/*`    -> back PHP-FPM (service JSON public)
- `/staff/*`      -> back PHP-FPM (rewrite vers `ecran/`, ecrans staff)

## Securite

- conteneurs applicatifs en user non-root :
  - back PHP-FPM : `comptoir` (uid 3400)
  - proxy nginx : `comptoir` (uid 3401)
- secrets via `.env` (jamais commit, voir `.env.example` + `.gitignore` racine)
- entetes nginx : X-Frame-Options SAMEORIGIN, X-Content-Type-Options nosniff,
  Referrer-Policy, `server_tokens off`
- healthcheck MySQL + `depends_on: condition: service_healthy` pour que le back
  ne demarre qu'une fois la bdd prete
- la bdd n'est pas exposee sur l'hote (juste dispo en interne)

## Pipeline CI (`.github/workflows/ci.yml`)

4 jobs qui s'enchainent (j'ai pas mis de job rollback, c'etait trop complique
pour ma 1ere CI, je le ferai au prochain projet) :

1. **verif** : `php -l` sur tout le bloc 2 + verifie que `index.html` existe
2. **base** : monte un MySQL en service, charge le schema, verifie que les
   tables principales existent et que les 3 comptes de demo ont bien ete crees
3. **image** : `docker compose build` des 2 images applicatives
4. **diffuser** : sur tag `v*`, enregistre le SHA dans un artifact (le vrai
   job ssh est en commentaire en attendant un serveur de prod)

## Lancer en local

```bash
cp .env.example .env       # mettre des mdp reels
docker compose up -d --build
docker compose logs -f back  # suivre les logs du back
```

Puis :
- borne : http://localhost/
- back-office : http://localhost/staff/

## Variables d'env attendues

| Variable  | Exemple        |
| --------- | -------------- |
| DB_ROOT   | un_root_solide |
| DB_BASE   | wakdo_compteur |
| DB_USER   | wakdo          |
| DB_CLE    | mdp_user       |

## Couper proprement

```bash
docker compose down            # garde les donnees
docker compose down -v         # efface aussi le volume mysql
```

## A finir

- vrai job de deploy SSH dans la CI
- un job rollback (en cas d'echec)
- HTTPS via Caddy ou letsencrypt

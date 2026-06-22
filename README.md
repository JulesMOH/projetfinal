# Wakdo - projet de fin de formation

C'est mon projet pour la certif. Une borne tactile de commande pour le
fast-food Wakdo, plus un petit back-office en PHP pour le staff (cuisine et
comptoir), et tout ca conteneurise pour la prod.

## Decoupage

Au depart on avait 4 blocs au choix, j'ai prefere bien faire 3 blocs
solides au lieu d'en bacler 4 :

- **`bloc1-frontend/`** : la borne client (HTML + CSS + JS vanilla)
- **`bloc2-backend/`** : le back-office en PHP POO (PDO + bcrypt + sessions)
- **`bloc5-devops/`** : Docker Compose + pipeline GitHub Actions

Chaque bloc a son propre README avec plus de details a l'interieur.

## Identite

- police : **Bricolage Grotesque** (sans-serif)
- palette : violet `#5e3a8c`, citron `#e8c547`, fond clair `#f7f5fb`

## Pour tout lancer (Docker)

```bash
cd bloc5-devops
cp .env.example .env       # mettre des vrais mots de passe
docker compose up -d --build
```

Puis :
- borne : http://localhost/
- back-office : http://localhost/staff/

Au premier demarrage `schema.sql` initialise la base (avec les 3 comptes de demo
en bcrypt).

## Comptes de demo

Mot de passe commun : `wakdo123`

- `admin` - acces a tout
- `cuisine` - ecran cuisine uniquement
- `comptoir` - ecran comptoir uniquement

## Ce qu'il me reste a finir

- HTTPS (Caddy avec letsencrypt c'est sur ma todo)
- un vrai deploy SSH dans la CI (pour l'instant c'est juste un artifact)
- un ecran historique des commandes du jour cote back-office

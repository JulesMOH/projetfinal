// Script de la borne Wakdo : gestion de la commande côté écran
// mohamed-jules

const URL_COMMANDE = '/service/commander.php';
const SUPPLEMENT_GRANDE = 0.50;

let categories = [];
let carte = {};
let categorieCourante = 'menus';
let plateau = [];
let modeService = '';
let menuEnCours = null;
let selection = { accompagnement: null, boisson: null, sauce: null };

document.addEventListener('DOMContentLoaded', () => {
    chargerCategories();
    chargerCarte();
});

function chargerCategories() {
    fetch('data/categories.json')
        .then((reponse) => reponse.json())
        .then((donnees) => { categories = donnees; })
        .catch(() => { categories = []; });
}

function chargerCarte() {
    fetch('data/produits.json')
        .then((reponse) => reponse.json())
        .then((donnees) => { carte = donnees; })
        .catch(() => { carte = {}; });
}

window.demarrer = function (mode) {
    modeService = mode;
    document.getElementById('entree').hidden = true;
    document.getElementById('atelier').hidden = false;
    document.getElementById('pied').hidden = false;
    document.getElementById('sceneMode').textContent = libelleMode(mode);
    dessinerRail();
    afficherCategorie('menus');
    rafraichirPlateau();
};

function dessinerRail() {
    const rail = document.getElementById('rail');
    rail.innerHTML = '<p class="rail-marque">Wakdo</p>';
    categories.forEach((cat) => {
        const bouton = document.createElement('button');
        bouton.className = cat.title === categorieCourante ? 'onglet actif' : 'onglet';
        bouton.innerHTML = `<img src="data/images${cat.image}" alt="" onerror="this.style.display='none'"><span>${capitale(cat.title)}</span>`;
        bouton.addEventListener('click', () => afficherCategorie(cat.title));
        rail.appendChild(bouton);
    });
}

function afficherCategorie(cle) {
    categorieCourante = cle;
    dessinerRail();
    document.getElementById('sceneTitre').textContent = capitale(cle);
    const zone = document.getElementById('cartes');
    zone.innerHTML = '';
    const liste = carte[cle] || [];
    liste.forEach((produit) => zone.appendChild(creerCarte(produit, cle)));
}

function creerCarte(produit, cle) {
    const article = document.createElement('article');
    article.className = 'produit';
    article.innerHTML = `
        <div class="produit-visuel">
            <img src="data/images${produit.image}" alt="${produit.nom}" onerror="this.style.opacity='0.3'">
        </div>
        <div class="produit-corps">
            <p class="produit-nom">${produit.nom}</p>
            <p class="produit-prix">${formatPrix(produit.prix)}</p>
        </div>`;
    const bouton = document.createElement('button');
    bouton.className = 'produit-bouton';
    if (cle === 'menus') {
        bouton.textContent = 'Composer';
        bouton.addEventListener('click', () => ouvrirCompose(produit));
    } else {
        bouton.textContent = 'Ajouter';
        bouton.addEventListener('click', () => ajouterArticle(produit));
    }
    article.querySelector('.produit-corps').appendChild(bouton);
    return article;
}

function ajouterArticle(produit) {
    plateau.push({ descriptif: produit.nom, montant: produit.prix, quantite: 1 });
    rafraichirPlateau();
}

// menu a composer : on choisit accompagnement, boisson et sauce (+0,50 si grande taille)
function ouvrirCompose(menu) {
    menuEnCours = menu;
    selection = { accompagnement: null, boisson: null, sauce: null };
    document.getElementById('composeTitre').textContent = menu.nom;
    document.getElementById('composeGrand').checked = false;
    const corps = document.getElementById('composeCorps');
    corps.innerHTML = '';
    corps.appendChild(blocChoix('accompagnement', 'Accompagnement', carte.frites || []));
    corps.appendChild(blocChoix('boisson', 'Boisson', carte.boissons || []));
    corps.appendChild(blocChoix('sauce', 'Sauce', carte.sauces || []));
    document.getElementById('voileCompose').hidden = false;
}

function blocChoix(type, titre, liste) {
    const bloc = document.createElement('div');
    bloc.className = 'compose-bloc';
    bloc.innerHTML = `<h3>${titre}</h3>`;
    const zone = document.createElement('div');
    zone.className = 'compose-choix';
    liste.forEach((produit) => {
        const puce = document.createElement('span');
        puce.className = 'puce';
        puce.textContent = produit.nom;
        puce.addEventListener('click', () => {
            zone.querySelectorAll('.puce').forEach((p) => p.classList.remove('choisie'));
            puce.classList.add('choisie');
            selection[type] = produit;
        });
        zone.appendChild(puce);
    });
    bloc.appendChild(zone);
    return bloc;
}

window.validerCompose = function () {
    if (!selection.accompagnement || !selection.boisson || !selection.sauce) {
        alert('Choisis un accompagnement, une boisson et une sauce.');
        return;
    }
    const grande = document.getElementById('composeGrand').checked;
    let montant = menuEnCours.prix + selection.accompagnement.prix + selection.boisson.prix + selection.sauce.prix;
    if (grande) montant += SUPPLEMENT_GRANDE;

    const detail = `${menuEnCours.nom} (${selection.accompagnement.nom}, ${selection.boisson.nom}, ${selection.sauce.nom}${grande ? ', grande taille' : ''})`;
    plateau.push({ descriptif: detail, montant: montant, quantite: 1 });
    rafraichirPlateau();
    fermerCompose();
};

window.fermerCompose = function () {
    document.getElementById('voileCompose').hidden = true;
};

function rafraichirPlateau() {
    const ul = document.getElementById('lignes');
    ul.innerHTML = '';
    plateau.forEach((ligne, index) => {
        const li = document.createElement('li');
        li.innerHTML = `
            <span class="lignes-detail">${ligne.descriptif}</span>
            <span class="lignes-prix">${formatPrix(ligne.montant * ligne.quantite)}
                <button class="lignes-retirer" onclick="retirerLigne(${index})" aria-label="Retirer">×</button>
            </span>`;
        ul.appendChild(li);
    });
    document.getElementById('lignesVide').hidden = plateau.length > 0;
    const total = totalPlateau();
    document.getElementById('panneauTotal').textContent = formatPrix(total);
    document.getElementById('piedTotal').textContent = formatPrix(total);
    document.getElementById('piedCompte').textContent = plateau.length;
}

window.retirerLigne = function (index) {
    plateau.splice(index, 1);
    rafraichirPlateau();
};

function totalPlateau() {
    return plateau.reduce((somme, ligne) => somme + ligne.montant * ligne.quantite, 0);
}

window.ouvrirPlateau = function () {
    document.getElementById('voilePlateau').hidden = false;
};
window.fermerPlateau = function () {
    document.getElementById('voilePlateau').hidden = true;
};

window.ouvrirValidation = function () {
    if (plateau.length === 0) {
        alert('Ton plateau est vide.');
        return;
    }
    document.getElementById('voilePlateau').hidden = true;
    document.getElementById('erreurNumero').hidden = true;
    document.getElementById('champNumero').value = '';
    document.getElementById('voileValidation').hidden = false;
};
window.fermerValidation = function () {
    document.getElementById('voileValidation').hidden = true;
};

window.envoyerCommande = function () {
    const champ = document.getElementById('champNumero');
    const numero = parseInt(champ.value, 10);
    if (!numero || numero < 1 || numero > 999) {
        document.getElementById('erreurNumero').hidden = false;
        return;
    }
    document.getElementById('erreurNumero').hidden = true;

    const total = totalPlateau();
    const corps = {
        numero: numero,
        formule: modeService === 'a_emporter' ? 'emporter' : 'sur_place',
        total: total,
        lignes: plateau.map((ligne) => ({
            nom: ligne.descriptif,
            prix: ligne.montant,
            quantite: ligne.quantite,
        })),
    };

    fetch(URL_COMMANDE, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(corps),
    })
        .then((reponse) => reponse.json())
        .then((retour) => afficherTicket(numero, total, retour.attente_min))
        .catch(() => afficherTicket(numero, total, null));
};

function afficherTicket(numero, total, attente) {
    document.getElementById('voileValidation').hidden = true;
    document.getElementById('ticketNumero').textContent = numero;
    document.getElementById('ticketMode').textContent = libelleMode(modeService);

    const ul = document.getElementById('ticketDetail');
    ul.innerHTML = '';
    plateau.forEach((ligne) => {
        const li = document.createElement('li');
        li.textContent = `${ligne.descriptif} × ${ligne.quantite}`;
        ul.appendChild(li);
    });

    document.getElementById('ticketTotal').textContent = `Total : ${formatPrix(total)}`;
    const minutes = attente || Math.floor(Math.random() * 12) + 4;
    document.getElementById('ticketAttente').textContent = `Temps d'attente estimé : ${minutes} min`;
    document.getElementById('voileTicket').hidden = false;
}

window.recommencer = function () {
    plateau = [];
    modeService = '';
    menuEnCours = null;
    rafraichirPlateau();
    document.getElementById('voileTicket').hidden = true;
    document.getElementById('voilePlateau').hidden = true;
    document.getElementById('atelier').hidden = true;
    document.getElementById('pied').hidden = true;
    document.getElementById('entree').hidden = false;
};

function libelleMode(mode) {
    return mode === 'sur_place' ? '🍽️ Sur place' : '🥡 À emporter';
}

function formatPrix(valeur) {
    return valeur.toFixed(2).replace('.', ',') + ' €';
}

function capitale(mot) {
    return mot.charAt(0).toUpperCase() + mot.slice(1);
}

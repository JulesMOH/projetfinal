<?php
require_once __DIR__ . '/Modele.php';

// Commande.php - une commande client
// cycle d'etat : arrivee -> lancement -> pret -> cloturee

class Commande extends Modele
{
    public const TABLE = 'commande';

    public int    $numero  = 0;
    public string $formule = 'sur_place';
    public float  $total   = 0.0;
    public string $etat    = 'arrivee';

    public function garder(): int
    {
        if ($this->id === null) {
            Bdd::req(
                'INSERT INTO commande (numero, formule, total, etat) VALUES (?, ?, ?, ?)',
                [$this->numero, $this->formule, $this->total, $this->etat]
            );
            $this->id = (int) Bdd::pdo()->lastInsertId();
        } else {
            Bdd::req(
                'UPDATE commande SET numero = ?, formule = ?, total = ?, etat = ? WHERE id = ?',
                [$this->numero, $this->formule, $this->total, $this->etat, $this->id]
            );
        }
        return $this->id;
    }

    // commandes a faire (cote cuisine)
    public static function pourCuisine(): array
    {
        return Bdd::req(
            "SELECT * FROM commande
             WHERE etat IN ('arrivee','lancement')
             ORDER BY ouverte_le ASC"
        )->fetchAll();
    }

    // commandes pretes a etre remises au client
    public static function pourComptoir(): array
    {
        return Bdd::req(
            "SELECT * FROM commande
             WHERE etat = 'pret'
             ORDER BY ouverte_le ASC"
        )->fetchAll();
    }

    public static function lignes(int $commandeId): array
    {
        return Bdd::req(
            'SELECT nom, prix, quantite FROM commande_ligne WHERE commande_id = ?',
            [$commandeId]
        )->fetchAll();
    }

    public function avancer(string $vers): void
    {
        $valides = ['lancement', 'pret', 'cloturee'];
        if (!in_array($vers, $valides, true)) return;

        if ($vers === 'cloturee') {
            Bdd::req(
                'UPDATE commande SET etat = ?, soldee_le = NOW() WHERE id = ?',
                [$vers, $this->id]
            );
        } else {
            Bdd::req(
                'UPDATE commande SET etat = ? WHERE id = ?',
                [$vers, $this->id]
            );
        }
        $this->etat = $vers;
    }

    public static function poserLigne(int $commandeId, string $nom, float $prix, int $quantite = 1): void
    {
        Bdd::req(
            'INSERT INTO commande_ligne (commande_id, nom, prix, quantite) VALUES (?, ?, ?, ?)',
            [$commandeId, $nom, $prix, $quantite]
        );
    }
}

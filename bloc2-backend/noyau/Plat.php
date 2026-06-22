<?php
require_once __DIR__ . '/Modele.php';

// Plat.php - un element de la carte (menu, burger, frite, sauce...)

class Plat extends Modele
{
    public const TABLE = 'plat';

    public string $nom      = '';
    public string $rubrique = '';
    public float  $prix     = 0.0;
    public ?string $image   = null;
    public int    $sortable = 1;

    public function garder(): int
    {
        if ($this->id === null) {
            $st = Bdd::req(
                'INSERT INTO plat (nom, rubrique, prix, image, sortable) VALUES (?, ?, ?, ?, ?)',
                [$this->nom, $this->rubrique, $this->prix, $this->image, $this->sortable]
            );
            $this->id = (int) Bdd::pdo()->lastInsertId();
        } else {
            Bdd::req(
                'UPDATE plat SET nom = ?, rubrique = ?, prix = ?, image = ?, sortable = ? WHERE id = ?',
                [$this->nom, $this->rubrique, $this->prix, $this->image, $this->sortable, $this->id]
            );
        }
        return $this->id;
    }

    // les plats sortables d'une rubrique donnee
    public static function parRubrique(string $rubrique): array
    {
        return Bdd::req(
            'SELECT * FROM plat WHERE rubrique = ? AND sortable = 1 ORDER BY nom',
            [$rubrique]
        )->fetchAll();
    }
}

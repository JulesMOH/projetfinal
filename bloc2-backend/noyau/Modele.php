<?php
require_once __DIR__ . '/Bdd.php';

// Modele.php - petite classe mere abstraite
// je l'ai garde tres minimale parce que les 3 entites ont des colonnes
// completement differentes : faire un INSERT/UPDATE generique aurait demande
// trop de plomberie pour pas grand chose. Du coup ici on a juste les 3 trucs
// vraiment communs : lister tout, retrouver par id, supprimer.

abstract class Modele
{
    public ?int $id = null;

    // chaque sous-classe definit son nom de table dans cette constante
    public const TABLE = '';

    public static function lister(): array
    {
        return Bdd::req('SELECT * FROM ' . static::TABLE . ' ORDER BY id')->fetchAll();
    }

    public static function parId(int $id): ?array
    {
        $r = Bdd::req('SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id])->fetch();
        return $r ?: null;
    }

    // chaque fille doit avoir sa propre methode de save (les colonnes varient)
    abstract public function garder(): int;

    public function effacer(): void
    {
        if ($this->id === null) return;
        Bdd::req('DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$this->id]);
    }
}

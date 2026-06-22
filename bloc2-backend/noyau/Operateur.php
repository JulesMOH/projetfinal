<?php
require_once __DIR__ . '/Modele.php';

// Operateur.php - un compte du personnel
// role : admin (tout), cuisine, comptoir

class Operateur extends Modele
{
    public const TABLE = 'operateur';

    public string $pseudonyme = '';
    public string $mdp_hash   = '';   // si non hache, on l'hache au garder()
    public string $role       = '';

    public function garder(): int
    {
        // si le hash ne commence pas par $2y$ on considere que c'est du clair
        // et on le hache ici
        $hash = (str_starts_with($this->mdp_hash, '$2y$') || str_starts_with($this->mdp_hash, '$2b$'))
            ? $this->mdp_hash
            : password_hash($this->mdp_hash, PASSWORD_BCRYPT);

        if ($this->id === null) {
            Bdd::req(
                'INSERT INTO operateur (pseudonyme, mdp_hash, role) VALUES (?, ?, ?)',
                [$this->pseudonyme, $hash, $this->role]
            );
            $this->id = (int) Bdd::pdo()->lastInsertId();
        } else {
            Bdd::req(
                'UPDATE operateur SET pseudonyme = ?, mdp_hash = ?, role = ? WHERE id = ?',
                [$this->pseudonyme, $hash, $this->role, $this->id]
            );
        }
        return $this->id;
    }

    public static function parPseudo(string $pseudo): ?array
    {
        $r = Bdd::req('SELECT * FROM operateur WHERE pseudonyme = ? LIMIT 1', [$pseudo])->fetch();
        return $r ?: null;
    }

    // verifie pseudo + mdp clair, renvoie la ligne ou null
    public static function authentifier(string $pseudo, string $clair): ?array
    {
        $op = self::parPseudo($pseudo);
        if ($op === null) return null;
        return password_verify($clair, $op['mdp_hash']) ? $op : null;
    }
}

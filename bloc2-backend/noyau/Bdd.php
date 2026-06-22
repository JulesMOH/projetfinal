<?php
// Bdd.php - point d'acces a la base, en singleton
// j'avais pas envie de passer la connexion partout en parametre, le singleton
// fait l'affaire tant que je reste sur un seul serveur

final class Bdd
{
    private static ?PDO $cx = null;

    private function __construct() {}
    private function __clone() {}

    public static function pdo(): PDO
    {
        if (self::$cx === null) {
            $hote = getenv('DB_HOTE') ?: '127.0.0.1';
            $base = getenv('DB_BASE') ?: 'wakdo_compteur';
            $user = getenv('DB_USER') ?: 'root';
            $mdp  = getenv('DB_CLE')  ?: '';

            self::$cx = new PDO(
                "mysql:host={$hote};dbname={$base};charset=utf8mb4",
                $user, $mdp,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$cx;
    }

    // helper : prepare + execute, renvoie le statement
    public static function req(string $sql, array $vals = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($vals);
        return $st;
    }
}

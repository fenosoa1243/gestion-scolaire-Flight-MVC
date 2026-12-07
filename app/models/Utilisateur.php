<?php

class Utilisateur
{
    public static function trouverParEmail(string $email): ?array
    {
        $st = Flight::db()->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function trouverParId(int $id): ?array
    {
        $st = Flight::db()->prepare('SELECT * FROM utilisateurs WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Le rôle est toujours 'etudiant' à l'inscription, quoi qu'envoie le client. */
    public static function creer(string $nom, string $prenom, string $email, string $motDePasse): int
    {
        $st = Flight::db()->prepare(
            "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe_hash, role)
             VALUES (?, ?, ?, ?, 'etudiant')"
        );
        $st->execute([$nom, $prenom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        return (int) Flight::db()->lastInsertId();
    }

    public static function marquerEmailVerifie(int $id): void
    {
        $st = Flight::db()->prepare('UPDATE utilisateurs SET email_verifie_le = ? WHERE id = ?');
        $st->execute([gmdate('Y-m-d H:i:s'), $id]);
    }

    public static function changerMotDePasse(int $id, string $motDePasse): void
    {
        $st = Flight::db()->prepare('UPDATE utilisateurs SET mot_de_passe_hash = ? WHERE id = ?');
        $st->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $id]);
    }
}

<?php

class Jeton
{
    /**
     * Crée un jeton et retourne sa valeur EN CLAIR (à mettre dans le lien e-mail).
     * Seule l'empreinte est stockée en base.
     */
    public static function creer(int $utilisateurId, string $type): string
    {
        $duree = Flight::get('config')['jetons'][$type];

        // Un seul jeton actif par utilisateur et par type
        $st = Flight::db()->prepare(
            'DELETE FROM jetons WHERE utilisateur_id = ? AND type = ? AND utilise_le IS NULL'
        );
        $st->execute([$utilisateurId, $type]);

        $clair = bin2hex(random_bytes(32));

        $st = Flight::db()->prepare(
            'INSERT INTO jetons (utilisateur_id, type, jeton_hash, expire_le)
             VALUES (?, ?, ?, ?)'
        );
        $st->execute([
            $utilisateurId,
            $type,
            hash('sha256', $clair),
            gmdate('Y-m-d H:i:s', time() + $duree),
        ]);

        return $clair;
    }

    /** Retourne la ligne du jeton s'il existe, n'est pas utilisé et n'a pas expiré. */
    public static function trouverValide(string $clair, string $type): ?array
    {
        $st = Flight::db()->prepare(
            'SELECT * FROM jetons
             WHERE jeton_hash = ? AND type = ? AND utilise_le IS NULL AND expire_le > ?'
        );
        $st->execute([hash('sha256', $clair), $type, gmdate('Y-m-d H:i:s')]);
        return $st->fetch() ?: null;
    }

    public static function consommer(int $id): void
    {
        $st = Flight::db()->prepare('UPDATE jetons SET utilise_le = ? WHERE id = ?');
        $st->execute([gmdate('Y-m-d H:i:s'), $id]);
    }
}

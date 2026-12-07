<?php

class TentativeConnexion
{
    public static function enregistrer(string $email, ?string $ip, bool $reussie): void
    {
        $st = Flight::db()->prepare(
            'INSERT INTO tentatives_connexion (email, adresse_ip, reussie, tentee_le)
             VALUES (?, ?, ?, ?)'
        );
        $st->execute([$email, $ip, $reussie ? 1 : 0, gmdate('Y-m-d H:i:s')]);
    }

    public static function tropDEchecs(string $email): bool
    {
        $cfg = Flight::get('config')['connexion'];
        $st = Flight::db()->prepare(
            'SELECT COUNT(*) FROM tentatives_connexion
             WHERE email = ? AND reussie = 0 AND tentee_le > ?'
        );
        $st->execute([$email, gmdate('Y-m-d H:i:s', time() - $cfg['fenetre_secondes'])]);
        return (int) $st->fetchColumn() >= $cfg['max_echecs'];
    }

    public static function effacerEchecs(string $email): void
    {
        $st = Flight::db()->prepare('DELETE FROM tentatives_connexion WHERE email = ? AND reussie = 0');
        $st->execute([$email]);
    }
}

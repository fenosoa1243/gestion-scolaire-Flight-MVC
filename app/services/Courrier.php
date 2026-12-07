<?php

class Courrier
{
    public static function envoyer(string $destinataire, string $sujet, string $corps): void
    {
        $cfg = Flight::get('config')['courrier'];

        if ($cfg['mode'] === 'mail') {
            mail($destinataire, $sujet, $corps, 'From: ' . $cfg['expediteur']);
            return;
        }

        // Mode développement : on écrit le message dans un fichier
        $entree = "=== " . date('Y-m-d H:i:s') . " ===\n"
                . "À : $destinataire\n"
                . "Sujet : $sujet\n\n"
                . $corps . "\n\n";
        file_put_contents($cfg['fichier'], $entree, FILE_APPEND | LOCK_EX);
    }
}

<?php

/** Échappe une valeur avant de l'afficher dans du HTML. */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Affiche une vue à l'intérieur du gabarit commun. */
function afficher(string $vue, array $donnees = [], string $titre = 'Gestion scolaire'): void
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

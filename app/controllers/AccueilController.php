<?php

class AccueilController
{
    public function index(): void
    {
        // Contrôle provisoire : à l'étape 2 il sera remplacé par un vrai filtre d'autorisation
        if (!Session::estConnecte()) {
            Flight::redirect('/connexion');
            return;
        }

        afficher('accueil', ['utilisateur' => Session::utilisateur()], 'Accueil');
    }
}

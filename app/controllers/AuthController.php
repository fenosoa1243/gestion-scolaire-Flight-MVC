<?php

class AuthController
{
    // ------------------------------------------------------------
    // Outils internes
    // ------------------------------------------------------------

    private function exigerCsrf(): void
    {
        $jeton = Flight::request()->data->csrf ?? null;
        if (!Session::verifierCsrf($jeton)) {
            Flight::halt(403, 'Requête invalide (jeton CSRF).');
        }
    }

    private function champ(string $nom): string
    {
        return trim((string) (Flight::request()->data->$nom ?? ''));
    }

    private function url(string $chemin): string
    {
        return rtrim(Flight::get('config')['url_base'], '/') . $chemin;
    }

    private function motDePasseErreur(string $mdp, string $confirmation): ?string
    {
        $min = Flight::get('config')['mot_de_passe_longueur_min'];
        if (mb_strlen($mdp) < $min) {
            return "Le mot de passe doit contenir au moins $min caractères.";
        }
        if ($mdp !== $confirmation) {
            return 'Les deux mots de passe ne sont pas identiques.';
        }
        return null;
    }

    // ------------------------------------------------------------
    // Inscription
    // ------------------------------------------------------------

    public function formulaireInscription(): void
    {
        afficher('auth/inscription', [], 'Inscription');
    }

    public function inscrire(): void
    {
        $this->exigerCsrf();

        $nom    = $this->champ('nom');
        $prenom = $this->champ('prenom');
        $email  = strtolower($this->champ('email'));
        $mdp    = (string) (Flight::request()->data->mot_de_passe ?? '');
        $conf   = (string) (Flight::request()->data->confirmation ?? '');

        $erreurs = [];
        if ($nom === '')    $erreurs['nom'] = 'Le nom est obligatoire.';
        if ($prenom === '') $erreurs['prenom'] = 'Le prénom est obligatoire.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }
        if ($e = $this->motDePasseErreur($mdp, $conf)) {
            $erreurs['mot_de_passe'] = $e;
        }

        if ($erreurs) {
            // On renvoie la saisie pour ne pas la perdre (sauf le mot de passe)
            afficher('auth/inscription', [
                'erreurs' => $erreurs,
                'ancien'  => ['nom' => $nom, 'prenom' => $prenom, 'email' => $email],
            ], 'Inscription');
            return;
        }

        // Si l'e-mail existe déjà, on ne crée rien, mais on répond de la même façon
        // pour ne pas révéler quelles adresses sont inscrites.
        if (Utilisateur::trouverParEmail($email) === null) {
            $id    = Utilisateur::creer($nom, $prenom, $email, $mdp);
            $jeton = Jeton::creer($id, 'verification_email');
            $lien  = $this->url('/verification-email/' . $jeton);

            Courrier::envoyer(
                $email,
                'Vérifiez votre adresse e-mail',
                "Bonjour $prenom,\n\nPour activer votre compte, ouvrez ce lien :\n$lien\n\n"
                . "Ce lien expire dans 24 heures."
            );
        }

        Session::flash('succes',
            "Si cette adresse peut être utilisée, un e-mail de vérification vient d'être envoyé.");
        Flight::redirect('/connexion');
    }

    // ------------------------------------------------------------
    // Vérification de l'e-mail
    // ------------------------------------------------------------

    public function verifierEmail(string $jeton): void
    {
        $ligne = Jeton::trouverValide($jeton, 'verification_email');

        if ($ligne === null) {
            Session::flash('erreur', 'Ce lien de vérification est invalide ou a expiré.');
            Flight::redirect('/connexion');
            return;
        }

        Utilisateur::marquerEmailVerifie((int) $ligne['utilisateur_id']);
        Jeton::consommer((int) $ligne['id']);

        Session::flash('succes', 'Votre adresse e-mail est vérifiée. Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }

    // ------------------------------------------------------------
    // Connexion / déconnexion
    // ------------------------------------------------------------

    public function formulaireConnexion(): void
    {
        if (Session::estConnecte()) {
            Flight::redirect('/');
            return;
        }
        afficher('auth/connexion', [], 'Connexion');
    }

    public function connecter(): void
    {
        $this->exigerCsrf();

        $email = strtolower($this->champ('email'));
        $mdp   = (string) (Flight::request()->data->mot_de_passe ?? '');
        $ip    = Flight::request()->ip;

        // 1. Trop d'échecs récents ? (même réponse que l'e-mail existe ou non)
        if (TentativeConnexion::tropDEchecs($email)) {
            afficher('auth/connexion', [
                'erreur' => 'Trop de tentatives. Réessayez dans quelques minutes.',
                'ancien' => ['email' => $email],
            ], 'Connexion');
            return;
        }

        // 2. Vérification du mot de passe.
        //    Si l'e-mail est inconnu, on vérifie quand même un faux hash
        //    pour que le temps de réponse ne trahisse pas l'existence du compte.
        $utilisateur = Utilisateur::trouverParEmail($email);
        $hash   = $utilisateur['mot_de_passe_hash'] ?? password_hash('factice', PASSWORD_DEFAULT);
        $valide = password_verify($mdp, $hash) && $utilisateur !== null;

        if (!$valide) {
            TentativeConnexion::enregistrer($email, $ip, false);
            afficher('auth/connexion', [
                'erreur' => 'Identifiants incorrects.', // message volontairement unique
                'ancien' => ['email' => $email],
            ], 'Connexion');
            return;
        }

        // 3. E-mail non vérifié (le mot de passe est correct, on peut donc être précis)
        if ($utilisateur['email_verifie_le'] === null) {
            afficher('auth/connexion', [
                'erreur' => "Votre adresse e-mail n'est pas encore vérifiée. Consultez l'e-mail reçu à l'inscription.",
                'ancien' => ['email' => $email],
            ], 'Connexion');
            return;
        }

        // 4. Succès
        TentativeConnexion::enregistrer($email, $ip, true);
        TentativeConnexion::effacerEchecs($email);
        Session::ouvrir($utilisateur);
        Flight::redirect('/');
    }

    public function deconnecter(): void
    {
        $this->exigerCsrf();
        Session::fermer();
        Session::flash('succes', 'Vous êtes déconnecté.');
        Flight::redirect('/connexion');
    }

    // ------------------------------------------------------------
    // Mot de passe oublié
    // ------------------------------------------------------------

    public function formulaireOubli(): void
    {
        afficher('auth/mot_de_passe_oublie', [], 'Mot de passe oublié');
    }

    public function envoyerLienOubli(): void
    {
        $this->exigerCsrf();
        $email = strtolower($this->champ('email'));

        $utilisateur = Utilisateur::trouverParEmail($email);
        if ($utilisateur !== null) {
            $jeton = Jeton::creer((int) $utilisateur['id'], 'reinitialisation_mdp');
            $lien  = $this->url('/reinitialisation/' . $jeton);

            Courrier::envoyer(
                $email,
                'Réinitialisation de votre mot de passe',
                "Bonjour {$utilisateur['prenom']},\n\nPour choisir un nouveau mot de passe, ouvrez ce lien :\n$lien\n\n"
                . "Ce lien expire dans 1 heure. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message."
            );
        }

        // Même réponse dans tous les cas
        Session::flash('succes',
            "Si un compte correspond à cette adresse, un e-mail de réinitialisation vient d'être envoyé.");
        Flight::redirect('/connexion');
    }

    public function formulaireReinit(string $jeton): void
    {
        if (Jeton::trouverValide($jeton, 'reinitialisation_mdp') === null) {
            Session::flash('erreur', 'Ce lien est invalide ou a expiré. Faites une nouvelle demande.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }
        afficher('auth/reinitialisation', ['jeton' => $jeton], 'Nouveau mot de passe');
    }

    public function reinitialiser(string $jeton): void
    {
        $this->exigerCsrf();

        $ligne = Jeton::trouverValide($jeton, 'reinitialisation_mdp');
        if ($ligne === null) {
            Session::flash('erreur', 'Ce lien est invalide ou a expiré. Faites une nouvelle demande.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        $mdp  = (string) (Flight::request()->data->mot_de_passe ?? '');
        $conf = (string) (Flight::request()->data->confirmation ?? '');

        if ($e = $this->motDePasseErreur($mdp, $conf)) {
            afficher('auth/reinitialisation', [
                'jeton'   => $jeton,
                'erreurs' => ['mot_de_passe' => $e],
            ], 'Nouveau mot de passe');
            return;
        }

        Utilisateur::changerMotDePasse((int) $ligne['utilisateur_id'], $mdp);
        Jeton::consommer((int) $ligne['id']); // un lien ne sert qu'une fois

        Session::flash('succes', 'Mot de passe modifié. Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }
}

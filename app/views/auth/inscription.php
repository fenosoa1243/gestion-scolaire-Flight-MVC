<?php $erreurs = $erreurs ?? []; $ancien = $ancien ?? []; ?>
<h2>Créer un compte</h2>
<form method="post" action="/inscription" novalidate>
    <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom" value="<?= e($ancien['nom'] ?? '') ?>" required>
    <?php if (!empty($erreurs['nom'])): ?><p class="erreur-champ"><?= e($erreurs['nom']) ?></p><?php endif; ?>

    <label for="prenom">Prénom</label>
    <input id="prenom" name="prenom" value="<?= e($ancien['prenom'] ?? '') ?>" required>
    <?php if (!empty($erreurs['prenom'])): ?><p class="erreur-champ"><?= e($erreurs['prenom']) ?></p><?php endif; ?>

    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" value="<?= e($ancien['email'] ?? '') ?>" required>
    <?php if (!empty($erreurs['email'])): ?><p class="erreur-champ"><?= e($erreurs['email']) ?></p><?php endif; ?>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password" required>
    <?php if (!empty($erreurs['mot_de_passe'])): ?><p class="erreur-champ"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>

    <label for="confirmation">Confirmer le mot de passe</label>
    <input id="confirmation" name="confirmation" type="password" required>

    <button type="submit">S'inscrire</button>
</form>
<p class="liens">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>

<?php $ancien = $ancien ?? []; ?>
<h2>Connexion</h2>
<?php if (!empty($erreur)): ?>
    <div class="message erreur"><?= e($erreur) ?></div>
<?php endif; ?>
<form method="post" action="/connexion" novalidate>
    <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">

    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" value="<?= e($ancien['email'] ?? '') ?>" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password" required>

    <button type="submit">Se connecter</button>
</form>
<p class="liens">
    <a href="/mot-de-passe-oublie">Mot de passe oublié ?</a><br>
    Pas de compte ? <a href="/inscription">S'inscrire</a>
</p>

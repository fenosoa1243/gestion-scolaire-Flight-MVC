<?php $erreurs = $erreurs ?? []; ?>
<h2>Nouveau mot de passe</h2>
<form method="post" action="/reinitialisation/<?= e($jeton) ?>" novalidate>
    <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">

    <label for="mot_de_passe">Nouveau mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password" required>
    <?php if (!empty($erreurs['mot_de_passe'])): ?><p class="erreur-champ"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>

    <label for="confirmation">Confirmer le mot de passe</label>
    <input id="confirmation" name="confirmation" type="password" required>

    <button type="submit">Enregistrer</button>
</form>

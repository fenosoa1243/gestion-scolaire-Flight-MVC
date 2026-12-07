<h2>Mot de passe oublié</h2>
<p>Saisissez votre adresse e-mail : si un compte existe, vous recevrez un lien.</p>
<form method="post" action="/mot-de-passe-oublie" novalidate>
    <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">

    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" required>

    <button type="submit">Envoyer le lien</button>
</form>
<p class="liens"><a href="/connexion">Retour à la connexion</a></p>

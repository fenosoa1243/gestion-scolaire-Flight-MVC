<?php $flash = Session::lireFlash(); $connecte = Session::utilisateur(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'Gestion scolaire') ?></title>
    <style>
        body { font-family: system-ui, sans-serif; background:#f2f4f8; margin:0; color:#1a1f36; }
        header { background:#232f73; color:#fff; padding:12px 24px; display:flex;
                 justify-content:space-between; align-items:center; }
        header a { color:#fff; text-decoration:none; font-weight:600; }
        main { max-width:420px; margin:40px auto; background:#fff; padding:28px;
               border-radius:10px; box-shadow:0 1px 4px rgba(0,0,0,.08); }
        label { display:block; margin-top:14px; font-weight:600; font-size:.9rem; }
        input { width:100%; padding:9px; margin-top:4px; box-sizing:border-box;
                border:1px solid #c5cbd8; border-radius:6px; font-size:1rem; }
        button { margin-top:18px; padding:10px 18px; background:#78b82a; color:#fff;
                 border:0; border-radius:6px; font-size:1rem; cursor:pointer; }
        button.lien { background:none; color:#fff; margin:0; padding:0; font-weight:600; }
        .message { padding:10px 12px; border-radius:6px; margin-bottom:14px; }
        .message.succes { background:#e7f5d8; border-left:4px solid #5a9a14; }
        .message.erreur { background:#fde8e8; border-left:4px solid #c0392b; }
        .erreur-champ { color:#c0392b; font-size:.85rem; margin:4px 0 0; }
        .liens { margin-top:18px; font-size:.9rem; }
        form.inline { display:inline; }
    </style>
</head>
<body>
<header>
    <a href="/">Gestion scolaire</a>
    <?php if ($connecte): ?>
        <form class="inline" method="post" action="/deconnexion">
            <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">
            <?= e($connecte['prenom']) ?> ·
            <button class="lien" type="submit">Se déconnecter</button>
        </form>
    <?php endif; ?>
</header>
<main>
    <?php if ($flash): ?>
        <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?= $contenu ?>
</main>
</body>
</html>

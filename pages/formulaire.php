<?php
/** @var array $erreurs */ /** @var string $nom */ /** @var string $message */ /** @var bool $ok */
$fichier = __DIR__ . '/../livre.txt';
$entrees = is_file($fichier)
    ? array_slice(array_reverse(file($fichier, FILE_IGNORE_NEW_LINES)), 0, 8) : [];
?>
<section class="hero hero-centre small">
  <h1><?= mots('Laissez votre trace.') ?></h1>
</section>
<section class="bento">
  <article class="card reveal span2">
    <?php if ($erreurs): ?>
      <div class="alert err" role="alert"><?= htmlspecialchars(implode(' ', $erreurs)) ?></div>
    <?php elseif ($ok): ?>
      <div class="alert good" role="status">Merci, votre message est enregistré !</div>
    <?php endif; ?>
    <form method="post" action="?page=formulaire">
      <label>Nom <input name="nom" maxlength="40" value="<?= htmlspecialchars($nom) ?>"></label>
      <label>Message <textarea name="message" rows="4" maxlength="500"><?= htmlspecialchars($message) ?></textarea></label>
      <button class="btn primary" type="submit">Envoyer</button>
    </form>
  </article>
  <article class="card reveal span2">
    <h2>Derniers messages</h2>
    <ul class="msgs">
      <?php foreach ($entrees as $e):
          [$date, $auteur, $texte] = array_pad(explode(' | ', $e, 3), 3, ''); ?>
        <li>
          <span class="avatar" aria-hidden="true"><?= htmlspecialchars(initiale($auteur)) ?></span>
          <div><strong><?= htmlspecialchars($auteur) ?></strong> <small><?= htmlspecialchars($date) ?></small>
          <p><?= htmlspecialchars($texte) ?></p></div>
        </li>
      <?php endforeach; ?>
      <?php if (!$entrees): ?><li class="muted">Aucun message pour l’instant.</li><?php endif; ?>
    </ul>
  </article>
</section>

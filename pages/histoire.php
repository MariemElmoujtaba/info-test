<?php
$frise = [
  1995 => ['Les débuts',   'Rasmus Lerdorf crée « Personal Home Page Tools ».'],
  1998 => ['PHP 3',        'Le langage devient populaire sur le web.'],
  2004 => ['PHP 5',        'Arrivée de la programmation orientée objet.'],
  2015 => ['PHP 7',        'Performances multipliées, types scalaires.'],
  2020 => ['PHP 8',        'JIT, types union, attributs, <code>match</code>.'],
];
?>
<section class="hero hero-centre small">
  <h1><?= mots('L’histoire d’un langage increvable.') ?></h1>
</section>
<section class="timeline">
  <?php $n = 0; foreach ($frise as $an => [$titre2, $texte]): $n++; ?>
    <article class="card reveal">
      <?= etape($n) ?>
      <span class="year"><?= $an ?></span>
      <h2><?= htmlspecialchars($titre2) ?></h2>
      <p><?= $texte ?></p>
    </article>
  <?php endforeach; ?>
</section>
<section class="bento">
  <article class="card reveal span2">
    <h2>Avant</h2>
    <pre><code>mysql_connect("localhost");
echo "Salut " . $_GET['nom'];</code></pre>
  </article>
  <article class="card reveal span2">
    <h2>Maintenant</h2>
    <pre><code>$pdo = new PDO($dsn, $user, $pass);
echo "Salut " . htmlspecialchars(
    $_GET['nom'] ?? 'inconnu');</code></pre>
  </article>
</section>

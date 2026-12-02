<?php
// Compteur de visites réel (fichier texte, verrouillé)
$f = __DIR__ . '/../visites.txt';
$fp = fopen($f, 'c+');
$visites = 1;
if ($fp && flock($fp, LOCK_EX)) {
    $visites = (int) stream_get_contents($fp) + 1;
    ftruncate($fp, 0); rewind($fp); fwrite($fp, (string) $visites);
    flock($fp, LOCK_UN);
}
if ($fp) fclose($fp);
?>
<section class="hero">
  <div class="hero-txt">
    <p class="tag reveal">PHP n’est pas mort</p>
    <h1><?= mots('Re-bienvenue au PHP, il a bien changé.') ?></h1>
    <p class="lead reveal">Typage strict, performances multipliées, syntaxe moderne. Découvrez ce que vous avez manqué.</p>
    <div class="cta reveal">
      <a class="btn primary" href="?page=histoire">Voir l’évolution</a>
      <a class="btn" href="?page=formulaire">Signer le livre d’or</a>
    </div>
  </div>
  <div class="hero-img"><?= elephant_hero() ?></div>
</section>

<section class="bento">
  <article class="card reveal span2 row2">
    <h2>Un routeur en 15 lignes</h2>
    <p>Pas de framework : <code>index.php</code> choisit la page, les gabarits font le reste.</p>
    <pre><code>$page = $_GET['page'] ?? 'accueil';
if (!isset($pages[$page])) {
    http_response_code(404);
    $page = 'erreur404';
}
require "pages/$page.php";</code></pre>
  </article>
  <article class="card reveal">
    <h2>Version PHP</h2>
    <p class="big"><?= PHP_VERSION ?></p>
    <p class="muted">celle qui sert cette page, en direct.</p>
  </article>
  <article class="card reveal">
    <h2>Visites</h2>
    <p class="big"><?= $visites ?></p>
    <p class="muted">compteur réel, stocké côté serveur.</p>
  </article>
  <article class="card reveal span2">
    <h2>Sécurisé</h2>
    <p>Échappement avec <code>htmlspecialchars</code>, validation côté serveur.</p>
  </article>
  <article class="card reveal span4">
    <h2>Rapide à lancer</h2>
    <p>Un seul fichier de commande : <code>php -S localhost:8000</code>.</p>
  </article>
</section>

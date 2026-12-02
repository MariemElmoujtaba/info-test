<?php /** @var array $pages */ /** @var string $titre */ /** @var string $page */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2ff">
  <title><?= htmlspecialchars($titre) ?> – PHP Reborn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="nav">
  <div class="nav-in">
    <a class="brand" href="?page=accueil"><?= elephant_mini() ?><span>PHP<b>Reborn</b></span></a>
    <nav aria-label="Navigation principale">
      <?php foreach ($pages as $slug => $libelle): ?>
        <a href="?page=<?= $slug ?>"<?= $slug === $page ? ' class="active" aria-current="page"' : '' ?>><?= htmlspecialchars($libelle) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main class="wrap">

<?php
require __DIR__ . '/includes/fonctions.php';
// Routeur minimal : index.php?page=accueil
$pages = [
    'accueil'    => 'Accueil',
    'histoire'   => 'Histoire',
    'formulaire' => 'Livre d’or',
];
$page = $_GET['page'] ?? 'accueil';
if (!is_string($page) || !isset($pages[$page])) {
    http_response_code(404);
    $page = 'erreur404';
    $titre = 'Erreur 404';
} else {
    $titre = $pages[$page];
}

// Variables du formulaire (remplies si besoin avant tout affichage)
$erreurs = [];
$nom = '';
$message = '';
$ok = isset($_GET['ok']);
if ($page === 'formulaire' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/traiter_formulaire.php';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . "/pages/$page.php";
require __DIR__ . '/includes/footer.php';

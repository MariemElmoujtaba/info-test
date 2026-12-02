<?php
// Traite l'envoi du livre d'or. Redirige après succès (évite le double envoi au rafraîchissement).
$nom = trim((string) ($_POST['nom'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($nom === '' || longueur($nom) > 40) {
    $erreurs[] = 'Le nom est obligatoire (40 caractères max).';
}
if (longueur($message) < 5 || longueur($message) > 500) {
    $erreurs[] = 'Le message doit faire entre 5 et 500 caractères.';
}

if (!$erreurs) {
    $nettoyer = fn(string $s) => str_replace(["\r", "\n", '|'], ' ', $s);
    $ligne = date('d/m/Y H:i') . ' | ' . $nettoyer($nom) . ' | ' . $nettoyer($message) . PHP_EOL;
    file_put_contents(__DIR__ . '/../livre.txt', $ligne, FILE_APPEND | LOCK_EX);
    header('Location: ?page=formulaire&ok=1');
    exit;
}

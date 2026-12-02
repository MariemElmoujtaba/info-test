<?php
require_once __DIR__ . '/dessins.php';

// Découpe un titre en mots <span> (animation CSS, sans JavaScript).
function mots(string $texte): string
{
    $html = '';
    foreach (preg_split('/\s+/', trim($texte)) as $i => $mot) {
        $html .= '<span class="word" style="--i:' . $i . '">' . htmlspecialchars($mot) . '</span> ';
    }
    return $html;
}

// Longueur d'un texte UTF-8 (fonctionne même si l'extension mbstring n'est pas activée).
function longueur(string $texte): int
{
    return function_exists('mb_strlen') ? mb_strlen($texte) : (int) preg_match_all('/./us', $texte);
}

// Première lettre (UTF-8) d'un nom, en majuscule, pour l'avatar du livre d'or.
function initiale(string $texte): string
{
    if (!preg_match('/\X/u', $texte, $m)) {
        return '?';
    }
    return function_exists('mb_strtoupper') ? mb_strtoupper($m[0]) : strtoupper($m[0]);
}

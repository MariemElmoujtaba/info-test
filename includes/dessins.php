<?php
// Illustrations SVG originales (Phil, l'éléphanteau violet, clin d'œil à l'« elePHPant » de PHP).
// Aucun JavaScript, aucune image externe.

function etoile(float $x, float $y, float $s = 1, string $cls = ''): string
{
    return '<path class="etoile ' . $cls . '" transform="translate(' . $x . ' ' . $y . ') scale(' . $s . ')" '
         . 'd="M0-8C1-2 2-1 8 0 2 1 1 2 0 8-1 2-2 1-8 0-2-1-1-2 0-8Z"/>';
}

// Visage d'éléphant vu de face, dessiné dans un carré de 200 x 200.
// $bas  : accessoires placés derrière la trompe (nœud papillon)
// $haut : accessoires placés devant (lunettes, couronne, pousse)
function elephant(string $bas = '', string $haut = ''): string
{
    return
        // grandes oreilles
        '<g class="oreille oreille-g"><ellipse cx="42" cy="96" rx="38" ry="46" fill="#8c78f0"/>'
      . '<ellipse cx="46" cy="98" rx="22" ry="30" fill="#ffc2d6"/></g>'
      . '<g class="oreille oreille-d"><ellipse cx="158" cy="96" rx="38" ry="46" fill="#8c78f0"/>'
      . '<ellipse cx="154" cy="98" rx="22" ry="30" fill="#ffc2d6"/></g>'
        // tête
      . '<ellipse cx="100" cy="98" rx="60" ry="58" fill="#a995ff"/>'
      . '<ellipse cx="78" cy="68" rx="16" ry="8" fill="#fff" opacity=".28" transform="rotate(-25 78 68)"/>'
        // touffe sur le front
      . '<path d="M92 44c2-10 12-10 14 0" stroke="#8c78f0" stroke-width="5" stroke-linecap="round" fill="none"/>'
        // yeux
      . '<g class="yeux"><circle cx="76" cy="92" r="7" fill="#2e2250"/><circle cx="78.500" cy="89.500" r="2.500" fill="#fff"/>'
      . '<circle cx="124" cy="92" r="7" fill="#2e2250"/><circle cx="126.500" cy="89.500" r="2.500" fill="#fff"/></g>'
        // accessoires derrière la trompe
      . $bas
        // trompe
      . '<g class="trompe"><path d="M100 112C100 150 98 168 114 170C126 171 130 160 126 152" stroke="#a995ff" stroke-width="28" '
      . 'stroke-linecap="round" fill="none"/>'
      . '<path d="M88 132h24M89 144h22M92 156h20" stroke="#8c78f0" stroke-width="3" stroke-linecap="round" opacity=".7"/></g>'
      . $haut;
}

// Accessoires réutilisables
function acc_noeud(): string
{
    return '<path d="M100 158l-44-18v36zM100 158l44-18v36z" fill="#ffb627"/><circle cx="100" cy="158" r="7" fill="#ff9a4d"/>';
}
function acc_lunettes(): string
{
    return '<g fill="none" stroke="#2e2250" stroke-width="4"><circle cx="76" cy="92" r="15"/><circle cx="124" cy="92" r="15"/><path d="M91 92h18"/></g>';
}
function acc_pousse(): string
{
    return '<path d="M100 44v-14" stroke="#4fbf73" stroke-width="4" stroke-linecap="round"/>'
         . '<path d="M100 32c-12-2-18-10-16-18 12 0 18 6 16 18zM100 32c12-2 18-10 16-18-12 0-18 6-16 18z" fill="#6fdc8c"/>';
}
function acc_couronne(): string
{
    return '<path d="M74 52l4-24 14 14 8-18 8 18 14-14 4 24z" fill="#ffb627" stroke="#ffb627" stroke-width="4" stroke-linejoin="round"/>';
}

// Logo : un petit visage d'éléphant blanc.
function elephant_mini(): string
{
    return '<svg class="logo-ele" viewBox="0 0 32 32" aria-hidden="true">'
         . '<ellipse cx="7.500" cy="15" rx="5.500" ry="7" fill="#fff" opacity=".7"/><ellipse cx="24.500" cy="15" rx="5.500" ry="7" fill="#fff" opacity=".7"/>'
         . '<ellipse cx="16" cy="15" rx="9.500" ry="9" fill="#fff"/>'
         . '<path d="M16 19c0 5 0 8 2.500 8 2 0 2.500-2 2-3.500" stroke="#fff" stroke-width="4.500" stroke-linecap="round" fill="none"/>'
         . '<circle cx="12.500" cy="14" r="1.500" fill="#5b3fd6"/><circle cx="19.500" cy="14" r="1.500" fill="#5b3fd6"/></svg>';
}

// Grande illustration de l'accueil.
function elephant_hero(): string
{
    return '<svg class="ele" viewBox="0 0 260 250" role="img" aria-label="Phil, un éléphanteau violet">'
         . '<ellipse cx="130" cy="232" rx="74" ry="9" class="ombre"/>'
         . '<g class="ele-corps"><g transform="translate(10 6) scale(1.2)">'
         . elephant(acc_noeud(), acc_lunettes() . acc_pousse())
         . '</g></g><g class="etoiles">'
         . etoile(36, 60, 1.4) . etoile(230, 84, 1.1, 'e2') . etoile(216, 30, .8, 'e3') . etoile(26, 150, .7, 'e3')
         . '</g></svg>';
}

// Les 5 étapes de la frise : Phil grandit en même temps que PHP (1 à 5).
function etape(int $n): string
{
    $echelle = [1 => .30, 2 => .34, 3 => .38, 4 => .42, 5 => .42][$n] ?? .42;
    $bas  = in_array($n, [2, 4, 5], true) ? acc_noeud() : '';
    $haut = ($n === 1 ? acc_pousse() : '')
          . (in_array($n, [3, 4, 5], true) ? acc_lunettes() : '')
          . ($n === 5 ? acc_couronne() : '');
    $x = 48 - 100 * $echelle;
    $y = 86 - 190 * $echelle;
    return '<svg class="etape" viewBox="0 0 96 96" aria-hidden="true">'
         . '<ellipse cx="48" cy="87" rx="26" ry="4" class="ombre"/>'
         . '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $echelle . ')">' . elephant($bas, $haut) . '</g>'
         . ($n === 5 ? etoile(16, 24, .9) . etoile(82, 36, .8, 'e2') : '')
         . '</svg>';
}

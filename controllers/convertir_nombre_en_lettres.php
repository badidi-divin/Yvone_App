<?php
function nombreEnLettres($nombre) {
    $unite = [
        '', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf',
        'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize',
        'dix-sept', 'dix-huit', 'dix-neuf'
    ];
    $dizaine = [
        '', '', 'vingt', 'trente', 'quarante', 'cinquante',
        'soixante', 'soixante', 'quatre-vingt', 'quatre-vingt'
    ];

    if (!is_numeric($nombre)) return false;

    $nombre = floor($nombre);

    if ($nombre == 0) return "zéro";

    $lettres = "";

    if ($nombre >= 1000000000) {
        $milliards = floor($nombre / 1000000000);
        $lettres .= nombreEnLettres($milliards) . " milliard" . ($milliards > 1 ? "s " : " ");
        $nombre %= 1000000000;
    }

    if ($nombre >= 1000000) {
        $millions = floor($nombre / 1000000);
        $lettres .= nombreEnLettres($millions) . " million" . ($millions > 1 ? "s " : " ");
        $nombre %= 1000000;
    }

    if ($nombre >= 1000) {
        $milliers = floor($nombre / 1000);
        if ($milliers == 1) {
            $lettres .= "mille ";
        } else {
            $lettres .= nombreEnLettres($milliers) . " mille ";
        }
        $nombre %= 1000;
    }

    if ($nombre >= 100) {
        $centaines = floor($nombre / 100);
        if ($centaines == 1) {
            $lettres .= "cent";
        } else {
            $lettres .= $unite[$centaines] . " cent";
        }
        $nombre %= 100;
        if ($nombre == 0 && $centaines > 1) {
            $lettres .= "s";
        }
        $lettres .= " ";
    }

    if ($nombre > 0) {
        if ($nombre < 20) {
            $lettres .= $unite[$nombre];
        } else {
            $diz = floor($nombre / 10);
            $unit = $nombre % 10;

            if ($diz == 7 || $diz == 9) {
                $diz--; // soixante-dix, quatre-vingt-dix
                $unit += 10;
            }

            $lettres .= $dizaine[$diz];

            if ($unit == 1 && $diz != 8) {
                $lettres .= "-et-un";
            } elseif ($unit > 0) {
                $lettres .= "-" . $unite[$unit];
            }

            if ($diz == 8 && $unit == 0) {
                $lettres .= "s"; // quatre-vingts
            }
        }
    }

    return trim($lettres);
}
?>

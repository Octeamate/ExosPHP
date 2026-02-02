<?php

// 4. BOUCLES
// 4.1 Boucle for (table de multiplication)
$nombre = 5;

for ($i = 1; $i <= 10; $i++) {
    echo "$nombre x $i = " . ($nombre * $i) . "<br>";
}

// 4.2 Boucle while (jeu du score)
$score = 0;

while ($score < 20) {
    $lancer = rand(1, 6);
    $score += $lancer;
    echo "Lancer : $lancer — Score : $score<br>";
}

echo "Vous avez atteint ou dépassé 20 points !<br>";


// 4.3 Boucle do...while
$nombre = -1;

do {
    if ($nombre <= 0) {
        echo "Erreur : veuillez saisir un nombre positif.<br>";
    }
    $nombre = 7;
} while ($nombre <= 0);

echo "Merci, vous avez saisi un nombre positif : $nombre<br>";

?>
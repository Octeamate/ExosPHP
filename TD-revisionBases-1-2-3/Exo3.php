<?php

// 3.Conditions :
// 3.1.Vérification de l'âge :
$age = 17;

if ($age >= 18) {
    echo "Vous êtes majeur<br>";
} else {
    echo "Vous êtes mineur<br>";
}

// 3.2 Catégorisation de l'âge
if ($age < 12) {
    echo "Vous êtes un enfant<br>";
} elseif ($age <= 17) {
    echo "Vous êtes un adolescent<br>";
} else {
    echo "Vous êtes un adulte<br>";
}

// 3.3 Vérification du sexe
$sexe = "femme";

if ($sexe == "homme") {
    echo "Bienvenue Monsieur<br>";
} else {
    echo "Bienvenue Madame<br>";
}

// 3.4 Combinaison de conditions
if ($sexe == "femme" && $age > 18) {
    echo "Vous êtes une femme majeure<br>";
} elseif ($sexe == "homme" && $age < 18) {
    echo "Vous êtes un homme mineur<br>";
} else {
    echo "Autre cas<br>";
}

if ($sexe == "femme") {
    if ($age > 18) {
        echo "Vous êtes une femme majeure<br>";
    } else {
        echo "Vous êtes une femme mineure<br>";
    }
} else {
    if ($age > 18) {
        echo "Vous êtes un homme majeur<br>";
    } else {
        echo "Vous êtes un homme mineur<br>";
    }
}


// 3.5 Condition ternaire
echo ($age >= 18) ? "Vous êtes majeur<br>" : "Vous êtes mineur<br>";


// 3.6 Affichage conditionnel
$connecte = true;
echo ($connecte) ? "Bienvenue !<br>" : "Veuillez vous connecter<br>";



?>
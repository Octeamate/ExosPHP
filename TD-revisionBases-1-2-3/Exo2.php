<?php

// 2.TABLEAUX
// 2.1.Tableaux indexé :
$couleurs = ["rouge", "vert", "bleu", "jaune"];
print_r($couleurs);
echo $couleurs[1];
$couleurs[1] = "jaune";
$couleurs[] = "violet";
unset($couleurs[2]);

// 2.2.Tableau associatif
$personne = [
    "nom" => "Dupont",
    "âge" => 30,
    "ville" => "Paris"
];
echo "<pre>";
print_r($personne);
echo "</pre>";
echo "Nom de la personne : " . $personne["nom"] . "<br>";
$personne["âge"] = 35;
$personne["pays"] = "France";
unset($personne["ville"]);

// 2.3. Parcours de tableaux
foreach ($couleurs as $couleur) {
    echo $couleur . "<br>";
}
$cles = array_keys($personne);
$valeurs = array_values($personne);

for ($i = 0; $i < count($personne); $i++) {
    echo $cles[$i] . " : " . $valeurs[$i] . "<br>";
}

// 2.4.Tableaux muultidimensionnels
$famille = [
    [
        "nom" => "Dupont",
        "âge" => 40,
        "ville" => "Paris"
    ],
    [
        "nom" => "Martin",
        "âge" => 35,
        "ville" => "Lyon"
    ],
    [
        "nom" => "Durand",
        "âge" => 12,
        "ville" => "Marseille"
    ]
];

foreach ($famille as $membre) {
    foreach ($membre as $cle => $valeur) {
        echo "$cle : $valeur<br>";
    }
    echo "<br>";
}

for ($i = 0; $i < count($famille); $i++) {
    $cles = array_keys($famille[$i]);
    $valeurs = array_values($famille[$i]);

    for ($j = 0; $j < count($famille[$i]); $j++) {
        echo $cles[$j] . " : " . $valeurs[$j] . "<br>";
    }
    echo "<br>";
}

?>
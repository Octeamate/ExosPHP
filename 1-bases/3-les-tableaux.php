<?php

echo "<h2>Les arrays</h2>";

//Déclaration d'un array
$fruits = array("pomme", "banane", "orange");
$legumes = ["carottes", "brocoli", "épinard"];

// on ne peut pas afficher directement un array avec echo : echo $fruits;

//pour afficher le contenu d'un array, on utilise print_r
echo"<pre>";
print_r($fruits);
echo"</pre>";

//On peut aussi utiliser var_dump pour afficher un array ou un autre type de données. L'avantage de var_dump est qu'il donne des infos supplémentaires comme le type de donnée et la taille.
//NB: var_dump est souvent utilisé pour le débogage. (UNIQUEMENT EN DEVELOPPEMENT)
var_dump($legumes);

echo"<h2>Quelques fonctions utiles pour les arrays<h2/>";

//count() : permet de compter le nombre d'élémentsdans un array
//sizeof() : fait la meme chose que count()
echo"Il y a" . count($fruits) . " fruits dans le tableau.<br>";
echo"Il y a" . sizeof($legumes) . " légumes dans le tableau.<br>";

//implode() : transforrme un array en une chaine de caractères. On lui passe en premier argument le séparateur, et en second la chaaine de caractères.
$liste = "PHP JavaScript HTML CSS SQL Python"; 
$technologies = explode(" ", $liste);
echo "<pre>";
print_r($technologies);
echo "</pre>";

// sort() : permet de trier un array dans l'ordre croissant.
sort($technologies);
echo "<pre>";
print_r($technologies);
echo "</pre>";

// rsort() : permet de trier un array dans l'ordre decroissant.
rsort($technologies);
echo "<pre>";
print_r($technologies);
echo "</pre>";

// array_merge() : permet de fusionner plusieurs arrays  en un seul.
$aliments = array_merge($fruits, $legumes);
echo "<pre>";
print_r($aliments);
echo "</pre>";

// in_array() : permet de vérifier si une valeur existe dans un array. Renvoie true si la valeur est trouvée,  false sinon.
if(in_array("banane", $fruits)){
    echo "La bananne est dans le tableau de fruits.<br>";
} else {
    echo "La bananne n'est pas dans le tableau de fruits.<br>";
}
//unset() : permet de supprimer les elements d'un array en spécifiant sa clé ou son index
unset($fruits[1]); //supprime "banane"

$user = [
    "nom" => "Doe",
    "prenom" => "John",
    "age" => 30
];

unset($user["age"]); // supprime l'élément avec la clé age



?>
<?php
echo "<h2> if/else eet opérateur de comparaison</h2>";

/*
isset() : permet de vérifier si une variable est définie et n'eest pas nulle
empty() : permet de vérifier si une variable est vide
*/


$var1 = 0;
$var2 = "";

if(empty($var1)){
    echo '$var1 est vide<br>';
}

if(empty($var2)){
    echo '$var2 est définie<br>';
}

// if/else

$a = 10;
$b = 5;
$c = 2;

if($a > $b){
    echo "La variable $a est plus grande que la variable $b<br>";
} else {
    echo "La variable $a n'est plus grande que la variable $b<br>";
}

//Condition avec && (ET logique)

if($a > $b && $b > $c){
    echo "La variable $a est plus grande que $b ET $b est plus grande que $c<br>";
} else {
    echo "La condition avec ET logique n'est pas remplie<br>";
}

// Condition avec || (OU logique)

if($a < $b || $b > $c){
    echo "$a est plus petite que $b OU $b est plus grande que $c<br>";
} else {
    echo "La condition avec OU logique n'est pas remplie<br>";
}

$isAdmin = true;
if($isAdmin){
    echo "Accès refusé. Vous n'êtes pas administrateur.<br>";
} else {
    echo "Bienvenu administrateur !<br>";
}

$age = 10;
if($age >= 18){
    echo "Vous êtes majeur.<br>";
} else {
    echo "Vous êtes mineurs.<br>";
}

//if ternaire
echo($age >= 18)
? "Vous êtes majeur (ternaire).<<br>"
: "Vous êtes mineur (ternaire).<br>";

// ?? coalescent null
$nom = "JANE";
$user = $nom ?? "Invité"; // si $nom est null, alors "Invité"
echo"Bonjour $user<br>";

$message = isset($message) ? $message : "Pas de messaage";
echo $message . "<br>";

//SWITCH
$couleur = "rouge";
switch($couleur){
    case "rouge":
        echo"La couleur est rouge<br>";
        break;
    case "bleu":
        echo"La couleur est bleu<br>";
        break;
    case "vert":
        echo"La couleur est vert<br>";
        break;
    default:
        echo"Couleur inconnue<br>";
        break;
}
//match expression (PHP 8.0+)
$message = match($couleur){
    "rouge" => "La couleur est rouge(match)<br>",
    "bleu" => "La couleur est bleu(match)<br>",
    "vert" => "La couleur est vert(match)<br>",
    default => "Couleur inconnue(match)<br>",
};

?>
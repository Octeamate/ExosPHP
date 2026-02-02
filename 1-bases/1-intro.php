<?php

/*
Ceci est un commentaire sur plusieurs lignes.
*/

//Ceci est un commentaire sur une seule ligne.

//echo est une instruction qui affiche du texte à l'écran.
echo "Bonjour le monde !";

echo "<h1> LES BASES DE PHP 8.5 </h1>";

// Les instructions en PHP se terminent toujours par un ";"
echo "<h2> Les variables : Déclarations, type et affectation </h2>";

//Pour une variable en PHP, on utilise le symbnole $ suivi du nom de la variable.
$nom = "Alice"; //Variable de type chaîne de charactères

echo $nom; // afiche Alice

//Les noms de variables en PHP sont sensibles à la casse.

$prenomUtilisateur = "Bob";
$prenomUtilisateur = "Charlie";

echo "<br>";
echo $prenomUtilisateur; // Affiche Bob
echo $prenomUtilisateur; //Affiche Charlie

echo "<h2> Type de variable</h2>";
//Type de variable en php

$age = 20;

echo(gettype($age)); //affiche integer
echo("<br>");

$mot = "Bonjour";
echo(gettype($mot)); //affiche string
echo ("<br>");

$prix = "19.99";
echo(gettype($prix)); //affiche string
echo ("<br>");

$taille = 1.75;
echo(gettype($taille)); //affiche double
echo ("<br>");

$isAdmin = true;
echo ("<br>");
echo(gettype($isAdmin)); //affiche boolean


$notes =  [15, 18, 20];
echo ("<br>");
echo(gettype($notes)); //affiche array


// ASSIGNATION PAR REFERENCE

echo "<hr>";
$promo1 = "B1";
$promo2 = &$promo1; // Assignation par référence


echo "<br>";
echo $promo2; // Affiche B1

$promo2 = "LA MANU B2";

echo "<br>";
echo $promo1;


// La concaténation en PHP se fait avec le point (.)
$nom= "DOE";
$prenom = "John";

// concaténation avec '.' les simple quotes.

echo 'Bonjour' . $prenom . ' ' . $nom . '!';
echo "<br>";

// concaténation avec accolades {}
echo "Bonjour {$prenom} {$nom} !";
echo "<br>";

echo 'Bonjour $prenom $nom !'; // Les simples quotes n'interprètent pas les variables

echo "<br>";
echo 'Aujourd\'hui, nous sommes le ' . date('d/m/y') . '.'; // utilisation de l'anislash pour échapper l'apostrophe

echo "<br>";
echo "Aujourd'hui, nous sommes le " . date('d/m/y') . ".";

// Concaténation avec l'oppérateur d'affectation .=

$nomComplet = "John DOE";
$nomComplet .= "Développeur web";


//hEREDOCS ermet de  faciliter l'affichage de texte sur plusieurs lignes. On peut inclure des variables sans avoir besoin de concaténer.
echo "<h2>Heredoc</h2>";

$heredocExample = <<<EOD
Ceci est un exemple de texte utilisant la syntaxe Heredoc.
Il permet d'inclure des variables  comme $prenom et $nom
sans avoir besoin de concaténer.
EOD;

echo "$heredocExample";

echo "<h2>Les constantes</h2>";
define("MA_VILLE", "Chartres");
echo "Je vis à " . MA_VILLE . "."; // affiche Je vis à Chartres

echo "<br>";


const PAYS = "France";
echo "Je vis en " . PAYS . "."; // affiche Je vis en France

echo "<br>";
// Les constantes magiques : Une Une constante magique est une constante prédéfinie en PHPP qqui fournis des informations spécifiques sur le code source


echo __LINE__; // Afficher le numéro de la ligne actuelle
echo"<br>";

echo __FILE__; // Afficher le chemin complet du fichier actuel
echo"<br>";

echo __DIR__; // Afficher le répertoire du fichier actuel
echo"<br>";

echo "<h2>Quelques fonctions de manipulation de chaînes</h2>";

$maNouvelleChaine = " Bonjour tout le monde";

// strtoupper : met en Majuscule tous les caractères d'une chaîne
echo strtoupper($maNouvelleChaine) . "<br>";

// strtolower : met en minuscule
echo strtolower($maNouvelleChaine) . "<br>";

//trim : Supprime les espaces (ou d'autres caractères) en début et fin de chaîne
echo trim($maNouvelleChaine) . "<br>";

//strlen : Retourne la longueure d'une chaine
echo strlen($maNouvelleChaine) . "<br>";

// ucfirst : Met en maj le premier caractère d'une chaine
echo ucfirst($maNouvelleChaine) . "<br>";

// ucwords : met en maj le premier caractère de chaque mot dans une chaîne
echo ucwords($maNouvelleChaine) . "<br>";

// substr : extrait une partie d'une chaine
echo substr($maNouvelleChaine, 2,7) . "<br>";// extrait 7 caractères à partir de l'index 2

// strpos : trouve la position de la première occurence d'une sous-chaîne dans une chaine
echo strpos($maNouvelleChaine, "tout") . "<br>";

//str_replace : remplace toutes les occurences d'une sous-chaine par une autre dans une chaine
echo str_replace("monde", "PHP", $maNouvelleChaine) . "<br>"; // affiche l'indexe où "tout" commence

// Division
// $quotient = $nb1 / $nb2;
//Modulo
// $quotient = $nb1 % $nb2;


//Opérations lors de l'affectation
echo "<h2>Operations lors de l'affectation</h2>";

$montant = 100;
$montant +=50;
echo "$montant" . "<br>";

$ristourne = 20;
$ristourne =- 5;
echo "$ristourne" . "<br>";

$facteur = 4;
$facteur /= 2;
echo "$facteur" . "<br>";

$dividend = 40;
$dividend *= 4;
echo "$dividend" . "<br>";

$reset = 10;
$reset %= 3;
echo "$reset" . "<br>";


?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h2 {
            background-color: brown;
            color: white;
            padding: 10px;
        }
    </style>
</head>
<body>
    <strong>
        <?php echo $nom; ?>
    </strong>

    <em>
        <?= $nom ?>
    </em>
</body>
</html>
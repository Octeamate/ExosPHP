<?php

// 1 VARIABLLES

// 1.1.Déclaration des variables :
$age = 22;
$taille = 1.57;
$nom = "Délali Vallory";
$est_majeur = true;

var_dump($age . "<br>");
var_dump($taille . "<br>");
var_dump($nom . "<br>");
var_dump($est_majeur);
echo("<br><br>");

// 1.2.Opérations arithmétiques :
$a = 6;
$b = 4;

$somme = $a + $b;
$difference = $a - $b;
$produit = $a * $b;
$quotient = $a / $b;

echo($somme . "<br>");
echo($difference . "<br>");
echo($produit . "<br>");
echo($quotient . "<br><br>");

// 1.3.Opérations de concaténation :
$phrase = 'Je m\'appelle ' . $nom . ' et j\'ai ' . $age . ' ans.';
echo($phrase);
echo"<br><br>";

// 1.4.Opérations d'affectationn :
$a += 2;
echo"$a" . "<br>";

$b -= 1;
echo"$b" . "<br>";

$b *= 2;
echo"$b" . "<br>";

$a /= 4;
echo"$a" . "<br><br>";

// 1.5.Conversion de type :
$age_str = "22";
$age_int = intval($age_str);
var_dump($age_int);
echo"<br>";
$age_str2 = strval($age);
var_dump($age_str2);
echo"<br><br>";

// 1.6.Afficher des résultats :
echo"$age" . "<br>";
echo"$taille" . "<br>";
echo"$nom" . "<br>";
echo"$est_majeur" . "<br>";
echo"$a" . "<br>";
echo"$b" . "<br>";
echo"$somme" . "<br>";
echo"$difference" . "<br>";
echo"$produit" . "<br>";
echo"$quotient" . "<br>";
echo"$phrase" . "<br>";
echo"$age_str" . "<br>";
echo"$age_int" . "<br>";
echo"$age_str2" . "<br>";

var_dump($age);
var_dump($taille);
var_dump($nom);var_dump($est_majeur);
var_dump($a);
var_dump($b);
var_dump($somme);
var_dump($difference);
var_dump($produit);
var_dump($quotient);
var_dump($phrase);
var_dump($age_str);
var_dump($age_int);
var_dump($age_str2);

?>
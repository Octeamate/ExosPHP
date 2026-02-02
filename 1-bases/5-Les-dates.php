<?php

/*
Pour manipuler les dates en php, la fonction principale est `date()`, qui permet de formater une date selon un formmat spécifié.
*/


$now = date("Y-m-d H:i:s"); // Format: Year-Month-Day Hour:Min:Second
echo $now . "<br>";

$year = date("Y"); // Année sur 4 chiffres
$month = date("m"); // Mois sur 2 chiffres
$day = date("d"); // Jour sur 2 chiffres
echo"$year-$month-$day <br>";
// Pour les heures, minutes et secondes
$hour = date("H"); // Heure sur 2 chiffres(24h)
$minute = date("i"); // Minutes sur 2 chiffres
$second = date("s"); // Secondes sur 2 chiffres
echo "$hour:$minute:$second <br>";

// Formater la  date au format français
$frenchDate = date("d/m/Y H:i:s");
echo $frenchDate;

// Définir un fuseau horairepar défaut
date_default_timezone_set('America/New_York');
echo date("H:i:s") . "<br>";

// Définir un fuseau horaire par défaut
date_default_timezone_set('Europe/Paris');
echo date("H:i:s") . "<br>";

// Le timestamp Unix(aussi appelé " époque Unix ") est le nombre de secondes écoulées depuis le 1er janvier 1970 à 00:00 UTC

$timestamp = time(); // Obtenir le timestamp actuel

echo "Timestamp actuel : " . $timestamp  . "<br>";

// Dans 1h il sera :
$isOneHour = time() + 3600; // 3600s = 1h
echo "Timestamp dans 1h : " . $timestamp . "<br>";

// Convertir un timestamp en date lisible
$readableDate = date("Y_m-d H:i:s", $timestamp);
echo "Date lisible du timestamp actuel : " . $readableDate . "<br>";

// strtotime permet de convertir une chaine de caractères en timestamp Unix
$dateString = "2024-12-25";
$timesStampFromString = strtotime($dateString);
echo "Timestamp pour $dateString : " . $timesStampFromString . "<br>";

//Passer une chaine à strtotime
$tomorrowToTimestamp = strtotime("tomorrow");
echo "Timestamp pour demain : " . $tomorrowToTimestamp . "<br>";
$nextWeekTimestamp = strtotime("+1 week");
echo "Timestamp pour la semaine prochaine : " . $nextWeekTimestamp . "<br>";


// La classe IntDateFormatter permet de formater les dates selon les conversions locales

// FULL ==> pour afficher la date complète
// LONG ==> Pour afficher la date longue
// MEDIUM ==> pour afficher la date moyenne
// SHORT ==> pour afficher la date courte
// NONE ==> pour ne pas afficher la date ou l'heure

$formater = new IntlDateFormatter(
    'fr_FR',
    IntlDateFormatter::MEDIUM,
    IntlDateFormatter::NONE,
    'Europe/Paris', // Optionnel si vous voulez spéccifier un fuuseau horaire
);
echo $formater->format(new DateTime()) . "<br>"; // Affiche la date complète en français

?>
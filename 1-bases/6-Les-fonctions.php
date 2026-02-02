<?php
// Déclaration d'une fonction simple
function sayHello() {
    echo "Hello, World! <br>";
}

// Appel de la fonction
sayHello();

// Fonction avec paramètres
function direBonjour($nom){
    echo "Bonjour, " . $nom ."!  <br>";
}

// Appel de la fonction avec différents arguments(une variable ou valeur directe)
$nom = "Jean";
direBonjour("Alice");
direBonjour($nom);

// Fonction avec param par défaut
function presentation($nom,$prenom,$age = "Inconnu"){
    echo "Je m'appelle $prenom $nom et j'ai $age ans. <br>";
}
presentation("Dupont", "Marie", 30);
presentation("Martin", "Paul");

// Fonction avec valeur de retour
// On utilise le mot clé return pour renvoyer une valeur depuis une fonction
// Tout code après un return dans une fonction ne sera pas exécuté

function calculTVA($montantHT, $tauxTVA = 20){
    $montantTTC = $montantHT * (1 + $tauxTVA / 100);
    return $montantTTC;
}
$result = calculTVA(100); // Appel sans stockage du resultat
echo "Montant TTC : " . $result . " €<br>";

// Appel direct dans une instruction echo
echo "Montant TTC pour 200 € HT : " . calculTVA(200, 5.5) . "<br>";

// La portée des variables

function jourSemaine() {
    $jour = "Mardi"; // Erreur : $jour n'existe que dans la fonction jourSemaine
    echo jourSemaine(); // Appel de la fonction pour appeler le jour

    

}
$ville = "Chartres";
function showCity(){
        global $ville; // Utilisation de la variable globale
        echo "Ville à l'intérieur de la  fonction : " . $ville . "<br>";
    }
showCity();

// Le typage en php
// Depuis PHP 7, on peut spécifier les typages des paramètres et du retour d'une fonction
function showUser(string $nom, int $age): string{
    return "Nom : $nom, Age : $age <br>";
    }
echo showUser("Sophie",25);

/**
* Permet de vérifier si une personne est majeur
* @param integer $age
* @return boolean
*/
function isAdult(int $age): bool {
    return $age >= 18;
}


?>
<?php

echo "<h2>Les structures itératives</h2>";

echo "<h3>La boucle while</h3>";

/*
while permet d'executer un bloc d'instructions tant qu'une condition est vraie.
*/

$i = 0; // Initialisation de la variable de contrôle qui est la valeur de départ.

while ($i < 5) { // Condition de la boucle
    echo"$i--";
    $i++; // Incrémentation de i pour eviter une boucle infinie.
}

while ($i < 5) { // Condition de la boucle
    if($i == 4){
        echo"$i";
    }else {
        echo"$i--";
    }
    
    $i++; // Incrémentation de i pour eviter une boucle infinie.
}

echo"<br>";

// Afficher la somme des nombre de 1 à 100

$counter = 0;
$somme = 0;

while ($counter <= 100) {
    $somme += $counter; // Equivaalent à $somme = $somme + $counter
    $counter++;
};
echo "La somme des nombres de 1 à &àà est : $somme";

echo "<h3>La bouccle do while</h3>";

/*
do while est similaire à while, mais la condition esst vérifiée après l'exécution du bloc d'instruction, c'est à dire qu'il s'éxecute au moins une fois avant de vérifier la condition.
*/

// Exemple simple ( générateur de nombre random pair entre 1 et 100)

do{
    $nombre=rand(1,100);
}while($nombre % 2 !== 0);

echo"Le nombre pair généré est : $nombre";

echo"<h3>La boucle for</h3>";

/*
for est utilisé lorsque le nombre d'itération est coonnu à l'avance. Il combine l'initialisation, la condition, et l'incrémentation en une seule ligne.

On lui passe troois paramètres : 
1. L'initialisation de la variablee de contrôle.
2. LA CONDITION DE CONTINUATION DE LA BOUCLE.
3. Sens (L'incrrémentation ou la décrémentation de la variable de contrôle)
*/

echo"<select>";
for ($j = 1; $j <= 31; $j++) {
    echo"<option value =\"$j\">$j</option>";
    // echo"<select>";
    // echo"<option>1</option>";
    // echo"<option>2</option>";
    // echo"<option>3</option>";
    // echo"<option>4</option>";
};
echo"</select>";

echo"<h3>La boucle foreach</h3>";

/*
foreach est spécialement conçu pour parcourir les tableaux. Il itère automatiquement sur chaque élément du tableau sans avoir besoin d'une variable de contrôle expplicite.
*/

$fruits = ["Pomme", "Banane", "Orange", "Raisin"];

foreach ($fruits as $fruit) {
    echo"$fruit <br>";
}

// Ou avec les clés . index represente la clé de l'élément courant

foreach ($fruits as $index => $fruit) {
    echo"Index $index : $fruit<br>";
}

?>
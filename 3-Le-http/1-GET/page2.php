<?php

/*
$_GET est une superglobale qui permmet de récupérer less paramètres passés dans l'URL via la methode GET.
Les paramètres sont accessibles sous forme de tableau aassociatifs.
Les superglobales sontt les variables prédéfinies par PHP et accessibles partout dans le script.
Tous les superglobales commencent par un underscore $_ suivi du nom de la variable en majuscule et sntt tous des tableaux associatifs.
*/


// if(isset($_GET)){
//     var_dump($_GET);

//     "La couleur est : $_GET[color] <br>";
//     echo "L'article est : $_GET[article] <br>";
//     "Le prix est : $_GET[prix] <br>";
// } else {
//     echo "Aucun paramètres dans l'URL";
// }


$color = isset($_GET['color']) ? $_GET['color'] : '';


?>

<h1>Page 2</h1>
<a href="./page1.php">Aller vers la page 1</a>
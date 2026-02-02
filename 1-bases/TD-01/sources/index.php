<?php
// déclaration de variable

$bs_title_class = 'text-center display-4';

$languages = ['C', 'Java', 'Perl'];

/**
 * Votre code ici
 */

// Question 1 
// « PHP est un acronyme récursif, qui signifie "PHP: Hypertext Preprocessor" : c'est 
// un langage de script HTML, exécuté côté serveur . Sa syntaxe est empruntée aux 
// langages C, Java et Perl , et est facile à apprendre. Le but de ce langage est de 
// permettre aux développeurs web d'écrire des pages dynamiques rapidement, mais 
// vous pouvez faire beaucoup plus avec PHP. » 
// Créez des variables et initialisez-les avec les mots surlignés.

$php = "PHP";
$phpDef = "PHP: Hypertext Preprocessor";
$script = "script";
$serveur = "serveur";

// Question 2 
// Créez deux variables et initialisez-les avec des nombres. 
$nb1 = 12;
$nb2 = 20;


// Question 3 
// Modifiez le paragraphe « #intro » et remplacez les mots surlignés par le 
// contenu des variables créées précédemment.


// Question 4 
// Ajoutez le contenu de la variable « $bs_title_class » au titre de votre page. 


// Question 5 
// Réalisez les calculs de la partie "opérations mathématiques".
$somme = 10 + 10;
$produit = 10 * 10;
$modulo = 10 % 10;
$soustraction = 10 - 10;
$division = 10 - 10;


// Question 6 
// Créez deux variables de type chaîne et stockez dans chacune d’elle une des 
// lignes du texte (voir html fourni).  
// Remplacez le contenu du paragraphe (balise html) par le résultat de la 
// concaténation des deux variables.
$ch1= "sit amet consectetur ";
$ch2= "high life accusamus ";

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Découverte des bases du PHP</title>
</head>

<body>
    <div class="container mt-5">
        <h1 class="<?php echo $bs_title_class; // écrire la class bootstrap du titre ici  ?>"> Découverte des base du PHP</h1>

        <p class="text-justify" id="intro">
            <abbr title="PHP: Hypertext Preprocessor"><mark><?= $php; ?></mark></abbr> est un acronyme récursif, qui signifie "<mark><?php echo $phpDef; ?></mark>" : c'est un langage de <mark><?php echo $script; ?></mark> HTML,
            exécuté côté <mark><?= $serveur; ?></mark> . Sa syntaxe est empruntée aux langages C, Java et Perl , et
            est facile à apprendre. Le
            but de ce langage est de permettre aux développeurs web d'écrire des pages dynamiques rapidement, mais vous
            pouvez faire beaucoup plus avec PHP.
        </p>
        <h2>Que peut-on faire avec PHP ?</h2>
        <div id="accordion" role="tablist">
            <div class="card">
                <div class="card-header" role="tab" id="headingOne">
                    <h3 class="mb-0">
                        <a data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Des opérations mathématiques avec les chiffres #1
                        </a>
                    </h3>
                </div>

                <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne">
                    <div class="card-body">
                        <p>Somme : 10 + 10 = <?= $somme; ?></p>
                        <p>Produit : 10 * 10 = <?= $produit; ?></p>
                        <p>Modulo : 10 % 10 = <?= $modulo; ?></p>
                        <p>Différence : 10 - 10 = <?= $soustraction; ?></p>
                        <p>Division : 10 / 10 = <?= $division; ?></p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" role="tab" id="headingTwo">
                    <h3 class="mb-0">
                        <a class="collapsed" data-toggle="collapse" href="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            Manipulation de texte #2
                        </a>
                    </h3>
                </div>
                <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
                    <div class="card-body">
                        <p>
                            <?php echo "{$ch1} {$ch2}"; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" role="tab" id="headingThree">
                    <h3 class="mb-0">
                        <a class="collapsed" data-toggle="collapse" href="#collapseThree" aria-expanded="false"
                            aria-controls="collapseThree">
                            Manipulation de booléen #3
                        </a>
                    </h3>
                </div>
                <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
                    <div class="card-body">
                        <h4>Comparaison de variables</h4>
                        <p>
                            La variable un est supérieure à la variable deux :
                            <!-- écrire votre code dans le span -->
                            <span>
                                <?= $nb1 > $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2"> résultat </span></p>
                        <p>La variable un est strictement supérieure à la variable deux :
                            <!-- écrire votre code dans le span -->
                            <span>
                                <?= $nb1 < $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2"> résultat </span>
                        </p>
                        <p>La variable un est égale à la variable deux :
                            <span>
                                <?= $nb1 == $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2"> résultat </span>
                        </p>
                        <p>La variable un est strictement égale à la variable deux :
                            <span>
                                <?= $nb1 === $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2">
                                résultat </span>
                        </p>
                        <p>La variable un est supérieure ou égale à la variable deux :
                            <span>
                                <?= $nb1 >= $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2">
                                résultat </span>
                        </p>
                        <p>La variable un est inférieure ou strictement égale à la variable deux :
                            <span>
                                <?= $nb1 <= $nb2 ?>
                            </span>
                            <span class="bg-secondary p-2"> résultat </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" role="tab" id="headingFour">
                    <h3 class="mb-0">
                        <a class="collapsed" data-toggle="collapse" href="#collapseFour" aria-expanded="false"
                            aria-controls="collapseFour">
                            Manipulation de liste #4
                        </a>
                    </h3>
                </div>
                <div id="collapseFour" class="collapse" role="tabpanel" aria-labelledby="headingFour">
                    <div class="card-body">
                        <h4>Liste des langages dont la syntaxe du PHP est inspirée</h4>
                        <!-- écrire votre code ici -->
                        <?= $languages[0] ?>
                        <?= $languages[1] ?>
                        <?= $languages[2] ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
</body>

</html>
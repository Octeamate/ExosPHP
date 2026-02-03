<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
}else{
    // Redirection vers l'etape 1 si les paramètres ne sont pas présents.
    header('Location:etape1.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'])
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PizHut - Confirmation de votre commande">
    <title>Confirmation - Votre commande | PizHut</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <?php
        require_once 'partials/_header.php';
        $current_step = 3;
        require_once 'partials/_steps.php';
        ?>



        <?php
        $image_number = rand(1, 3);
        echo '<div class="pizza-image">';
        echo '<img src="assets/images/pizza' . $image_number . '.jpg" alt="Pizza délicieuse">';
        echo '</div>';
        ?>

        <div class="info-section">
            <h3> Livraison de votre commande </h3>
            <p>
                <strong>Nom : <?= $nom ?></strong>
            </p>
            <p>
                <strong>Prénom : <?= $prenom ?></strong>
            </p>
            <p>
                <strong>Email : <?= $email ?></strong>
            </p>
            <p>
                <strong>Adresse : <?= $adresse ?></strong><br>
            </p>
        </div>

        <div class="total-price">
            <h3>
                TOTAL :
            </h3>
        </div>
    </div>

    <div class="form-actions">
        <a href="etape1.php" class="btn">
            + Nouvelle commande
        </a>
    </div>



    </div>
</body>

</html>
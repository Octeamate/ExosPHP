<?php

if(isset($_GET['taille']) && isset($_GET['pate'])){
$taille = $_GET['taille'];
$pate = $_GET['pate'];
}else{
    // Redirection vers l'etape 1 si les paramètres ne sont pas présents.
    header('Location:etape1.php');
    exit();
};

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PizHut - Vos coordonnées de livraison">
    <title>Étape 2 - Vos coordonnées | PizHut</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <div class="container">
        <?php
        require_once 'partials/_header.php';
        $current_step = 2;
        require_once 'partials/_steps.php';
        ?>

        <div class="recap-box">
            <h3>Votre sélection :</h3>

            <p><strong>Taille :</strong> <?= $taille ?></p>
            <p><strong>Type de pâte :</strong> <?= $pate ?></p>
        </div>

        <form action="confirmation.php" method="POST" id="coordonnees-form">

        <input type="hidden" name="taille" value="<?= $taille ?>">
        <input type="hidden" name="pate" value="<?= $pate ?>">

            <div class="form-group">
                <label for="nom">Nom <span style="color: red;">*</span> :</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    required
                    placeholder="Dupont"
                    minlength="2">
            </div>

            <div class="form-group">
                <label for="prenom">Prénom <span style="color: red;">*</span> :</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    required
                    placeholder="Jean"
                    minlength="2">
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color: red;">*</span> :</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="jean.dupont@example.com">
            </div>

            <div class="form-group">
                <label for="adresse">Adresse de livraison <span style="color: red;">*</span> :</label>
                <textarea
                    id="adresse"
                    name="adresse"
                    required
                    placeholder="12 rue de la Pizza&#10;75000 Paris"
                    minlength="10"></textarea>
            </div>

            <div class="form-group">
                <label>Ingrédients supplémentaires (+1€ chacun) :</label>
                <div class="checkbox-group">
                    <div class="checkbox-option">
                        <input
                            type="checkbox"
                            id="champignons"
                            name="ingredients[]"
                            value="champignons">
                        <label for="champignons">
                            <img src="assets/images/champignon.png" alt="Champignons" class="ingredient-icon"> Champignons
                        </label>
                    </div>
                    <div class="checkbox-option">
                        <input
                            type="checkbox"
                            id="olives"
                            name="ingredients[]"
                            value="olives">
                        <label for="olives">
                            <img src="assets/images/olive.png" alt="Olives" class="ingredient-icon"> Olives
                        </label>
                    </div>
                    <div class="checkbox-option">
                        <input
                            type="checkbox"
                            id="poivrons"
                            name="ingredients[]"
                            value="poivrons">
                        <label for="poivrons">
                            <img src="assets/images/poivron.png" alt="Poivrons" class="ingredient-icon"> Poivrons
                        </label>
                    </div>
                    <div class="checkbox-option">
                        <input
                            type="checkbox"
                            id="oignons"
                            name="ingredients[]"
                            value="oignons">
                        <label for="oignons">
                            <img src="assets/images/oignon.png" alt="Oignons" class="ingredient-icon"> Oignons
                        </label>
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div class="form-actions">
                <a href="etape1.php" class="btn btn-secondary">
                    ← Retour
                </a>
                <button type="submit" class="btn">
                    Commander →
                </button>
            </div>

        </form>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PizHut - Commandez votre pizza en ligne">
    <meta name="author" content="PizHut">
    <title>Étape 1 - Choix de la pizza | PizHut</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">

        <?php
        require_once 'partials/_header.php';
        $current_step = 1;
        require_once 'partials/_steps.php';
        ?>


        <form action="etape2.php" method="GET" id="pizza-form">

            <div class="form-group">
                <label for="taille-pizza">Choisissez la taille de votre pizza :</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="petite" name="taille" value="petite" required>
                        <label for="petite">
                            <span class="size-name">Petite</span>
                            <span class="price">8€</span>
                        </label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="moyenne" name="taille" value="moyenne">
                        <label for="moyenne">
                            <span class="size-name">Moyenne</span>
                            <span class="price">12€</span>
                        </label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="grande" name="taille" value="grande">
                        <label for="grande">
                            <span class="size-name">Grande</span>
                            <span class="price">16€</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="type-pate">Choisissez le type de pâte :</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="fine" name="pate" value="fine" required>
                        <label for="fine">
                            <span class="pate-name">Pâte Fine</span>
                        </label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="epaisse" name="pate" value="epaisse">
                        <label for="epaisse">
                            <span class="pate-name">Pâte Épaisse</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">
                    Suivant →
                </button>
            </div>

        </form>
    </div>
</body>

</html>
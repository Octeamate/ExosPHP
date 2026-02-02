<?php
// récupération des données du cvs dans un tableau php;
$lines = file('assets/departments_regions_france_2016.csv');
 
foreach ($lines as $line) {
    $deps_regions[] = str_getcsv($line, ',', '"', '\\');
}
 
// echo "<pre>";
// var_dump($deps_regions);
// echo "</pre>";
 
?>
 
<!DOCTYPE html>
<html lang="fr">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
 
    <title>Département Région de France</title>
    <style>
        .container {
            margin-top: 50vh;
            transform: translateY(-50%);
        }
        body {
            background: url(assets/img/bg-white.jpg) left center / cover no-repeat;
        }
    </style>
</head>
 
<body>
    <div class="container">
        <h1 class="text-center">Formulaire d'inscription</h1>
        <div class="row justify-content-center">
            <div class="col-md-5">
 
                   <div class="container">
        <h1 class="text-center">Formulaire d'inscription</h1>
        <div class="row justify-content-center">
            <div class="col-md-5">
                <form>
                    <fieldset>
                        <legend>Votre identité</legend>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" id="nom" class="form-control" placeholder="Entrez votre nom">
                        </div>
 
                        <div class="mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance</label>
                            <input type="date" id="date_naissance" class="form-control">
                        </div>
 
 
                        <div class="mb-3">
                            <label for="departement" class="form-label">Département</label>
                            <select id="departement" class="form-select form-control">
                                <option value="">Selectionner votre département</option>
                                <?php
                                    foreach($deps_regions as $dep) :
                                ?>
                                <option value="<?= $dep[0] ?>"><?= $dep[1] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="region" class="form-label">Région</label>
                            <select id="region" class="form-select form-control">
                                <option value="">Selectionner votre région</option>
                                <?php
                                    foreach($deps_regions as $reg) :
                                ?>
                                <option value="<?= $reg[2] ?>"><?= $reg[3] ?></option>
                                <?php endforeach; ?>
                            </select>
                            </select>
                        </div>
 
                        <button type="submit" class="btn btn-primary">S'inscrire</button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
 
 
                <!-- Crééz votre formulaire ici -->
            </div>
        </div>
    </div>
 
 
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
 
</html>
 
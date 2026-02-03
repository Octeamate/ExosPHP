<?php

// Si le formulaire est soumis et que la méthode est POST alors on traite les données
$errors = [
    'nom' =>"",
    'prenom' =>"",
    'email' =>"",
    'message' =>"",
];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // $_POST est une superglobale qui contient les données envoyées viia la méthode POST du formulaire.
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Mes conditions
    if(empty($nom) || strlen($nom) < 2){
        $errors['nom']="<span style='color:red;'> Erreur : Le nom doit contenir au moins 2 caractères.</span> <br>";
    }

    if(empty($prenom) || strlen($prenom) < 2){
        $errors['prenom']="<span style='color:red;'>Erreur : Le prénom doit contenir au moins 2 caractères.</span><br>";
    }

    // Utilisation de filter_var pour valider le format de l'email
    // filter_var est une fonction PHP qui filtre une variable avec un filtre spécifique
    // FILTER_VALIDATE_EMAIL est un filtre prédéfini qui valide si la variable est une adresse email au format correct
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email']="<span style='color:red;'>Erreur : Le mail doit contenir au moins 4 caractères.</span><br>";
    }

    if(empty($message) || strlen($message) < 10){
        $errors['message']="<span style='color:red;'>Erreur : Le message doit contenir au moins 10 caractères.</span>";
    }
};

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de contact</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            max-width: 400px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <form action="" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= $nom ?? "" ?>">
        <?= $errors['nom'] ?>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= $prenom ?? "" ?>">
        <?= $errors['prenom'] ?>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= $email ?? "" ?>">
        <?= $errors['email'] ?>

        <label for="message">Message :</label>
        <textarea id="message" name="message" rows="4" cols="50"><?= $message ?? "" ?></textarea>
        <input type="submit" value="Envoyer">
        <?= $errors['message'] ?>
    </form>
</body>

</html>
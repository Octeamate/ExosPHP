<?php

$eod = <<<EOD
Création du formulaire d'inscription Créez un formulaire avec les champs suivants : 
    - Civilité : Choix avec des boutons radio ("M" pour Monsieur, "Mme" pour Madame) 
    - Pseudo : Champ texte pour saisir un pseudo 
    - Email : Champ texte pour saisir une adresse e-mail 
    - Téléphone : Champ texte pour saisir un numéro de téléphone 
    - Mot de passe : Champ texte pour saisir un mot de passe 
    - Adresse : Champ texte pour saisir l'adresse postale 
    - Code postal : Champ texte pour saisir un code postal 
    - Ville : Champ texte pour saisir la ville 
    - Pays : Champ texte pour saisir le pays 
    - Bouton d'envoi : Bouton pour soumettre le formulaire

Traitement PHP du formulaire

Lorsque le formulaire est soumis, récupérez les données et affichez-les à l'écran.
Validation des champs Implémentez les vérifications suivantes et affichez un message d'erreur sous le champ concerné en cas de problème : 
    - Si un champ est vide, un message d'erreur doit s'afficher sous ce champ. 
    - Si la longueur du pseudo est inférieure à 2 caractères, un message d'erreur doit s'afficher. 
    - Si la longueur du pseudo est supérieure à 20 caractères, un message d'erreur doit s'afficher. 
    - Si la longueur du mot de passe est inférieure à 8 caractères, un message d'erreur doit s'afficher. 
    - Si la longueur du code postal n'est pas égale à 5 caractères, un message d'erreur doit s'afficher. 4. Affichage des erreurs 
    - Chaque message d'erreur doit être associé à un champ spécifique et s'afficher uniquement si la condition de validation échoue.
EOD;

// Tableau pour stocker les messages d'erreurs
$errors = [
    'civilité' => "",
    'pseudo' => "",
    'email' => "",
    'tel' => "",
    'password' => "",
    'adresse' => "",
    'codeP' => "",
    'city' => "",
    'country' => "",
];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $civilité = $_POST['civilité'] ?? '';
    $pseudo = $_POST['pseudo'] ?? '';
    $email = $_POST['email'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $password = $_POST['password'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $codeP = $_POST['codeP'] ?? '';
    $city = $_POST['city'] ?? '';
    $country = $_POST['country'] ?? '';

    if(empty($pseudo) || strlen($pseudo) <2){
        $errors['pseudo'] = "<span style='color:red;'>Erreur : Le pseudo doit contenir au moins 2 caractères.</span>";
    }elseif(strlen($pseudo) >20){
        $errors['pseudo'] = "<span style='color:red;'>Erreur : Le pseudo ne doit pas dépasser 20 caractères.</span>";
    }

    if(empty($email)){
        $errors['email'] = "<span style='color:red;'>Erreur : Votre mail est obligatoire</span>";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email'] = "<span style='color:red;'>Erreur : L'email n'est pas valide.</span>";
    }

    if(empty($tel) || strlen($tel) < 10){
        $errors['tel'] = "<span style='color:red;'>Erreur : Le telephone doit contenir au moins 10 caractères.</span>";
    }elseif(strlen($tel) > 20){
        $errors['tel'] = "<span style='color:red;'>Erreur : Le telephone ne doit pas dépasser 20 caractères.</span>";
    }

    if(empty($password) || strlen($password) < 10){
        $errors['password'] = "<span style='color:red;'>Erreur : Le mot de passe doit contenir au moins 10 caractères.</span>";
    }elseif(strlen($password) > 20){
        $errors['password'] = "<span style='color:red;'>Erreur : Le mot de passe ne doit pas dépasser 20 caractères.</span>";
    }

    if(empty($codeP) || strlen($codeP) < 5){
        $errors['codeP'] = "<span style='color:red;'>Erreur : Le code postal doit contenir au moins 5 caractères.</span>";
    }elseif(strlen($codeP) > 5){
        $errors['codeP'] = "<span style='color:red;'>Erreur : Le code postal ne doit pas dépasser 5 caractères.</span>";
    }

    if(empty($city) || strlen($city) < 10){
        $errors['city'] = "<span style='color:red;'>Erreur : La ville doit contenir au moins 10 caractères.</span>";
    }elseif(strlen($city) > 20){
        $errors['city'] = "<span style='color:red;'>Erreur : La ville ne doit pas dépasser 20 caractères.</span>";
    }

    if(empty($country) || strlen($country) < 10){
        $errors['country'] = "<span style='color:red;'>Erreur : Le pays doit contenir au moins 10 caractères.</span>";
    }elseif(strlen($country) > 20){
        $errors['country'] = "<span style='color:red;'>Erreur : Le pays ne doit pas dépasser 20 caractères.</span>";
    }
}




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
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="radio"],
        #madame,
        #monsieur {
            display: inline;
        }

        input[type="submit"] {
            background-color: #634caf;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #4c45a0;
        }
    </style>
</head>

<body>
    <form action="" method="post">
        <input type="radio" name="civilité" value="M" <?php if (isset($civilité) && $civilité === 'M') echo 'checked'; ?>> M
        <label for="civilité">M</label>
        <?= $errors['civilité'] ?>

        <input type="radio" name="civilité" value="Mme"  <?php if (isset($civilité) && $civilité === 'Mme') echo 'checked'; ?>>Mme
        <label for="civilité">Mme</label>
        <?= $errors['civilité'] ?>

        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" pattern="[a-zA-Z]+" value="<?= $pseudo ?? "" ?>">
        <?= $errors['pseudo'] ?>

        <label for="email">Email :</label>
        <input type="text" id="email" name="email" value="<?= $email ?? "" ?>">
        <?= $errors['email'] ?>

        <label for="phone">Tel :</label>
        <input type="tel" id="phone" name="tel" value="<?= $tel ?? "" ?>">
        <?= $errors['tel'] ?>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" minlength="10" pattern="[a-zA-Z]+[0-9]+.*">
        <?= $errors['password'] ?>

        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" value="<?= $adresse ?? "" ?>">
        <?= $errors['adresse'] ?>

        <label for="codeP">Code postal</label>
        <input type="text" id="codeP" name="codeP" value="<?= $codeP ?? "" ?>">
        <?= $errors['codeP'] ?>
        
        <label for="city">Ville</label>
        <input type="text" id="city" name="city" value="<?= $city ?? "" ?>">
        <?= $errors['city'] ?>

        <label for="country">Pays</label>
        <input type="text" id="country"  name="country">
        <?= $errors['country'] ?>

        <input type="submit" value="Envoyer">
    </form>
</body>

</html>
<?php

// Les erreurs
$errors = [
    'nom' => "",
    'prenom' => "",
    'email' => "",
    'age' => "",
    'check' => ""
];

// Je recherche la methode
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';

};
// Pour le champ nom
if(empty($nom)){
    $errors['nom'] = "<span style='color:red;'> Erreur : Le nom est requis</span>";
}elseif(strlen($nom) < 2){
    $errors['nom'] = "<span style ='color:red;'>Erreur : Le nom ne peut être inférieur à 2 caractères.</span>";
}elseif(strlen($nom) > 50){
    $errors['nom'] = "<span style ='color:red;'>Erreur : Le nom ne peut pas dépasser 50 caractèrres.</span>";
};

// Pour le champ prenom
if(empty($prenom)){
    $errors['prenom'] = "<span style='color:red;'> Erreur : Le prénom est requis</span>";
}elseif(strlen($prenom) < 2){
    $errors['nom'] = "<span style ='color:red;'>Erreur : Le prénom ne peut être inférieur à 2 caractères.</span>";
}elseif(strlen($prenom) > 50){
    $errors['prenom'] = "<span style ='color:red;'>Erreur : Le prénom ne peut pas dépasser 50 caractèrres.</span>";
};

// Pour le champ email
if(empty($email)){
    $errors['email'] = "<span style='color:red;'> Erreur : L'email est requis</span>";
} elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors['email'] = "<span style='color:red;'> Erreur : L'email est incorrect</span>";
}

// Pour le champ age
if(empty($age)){
    $errors['age'] = "<span style='color:red;'> Erreur : L'age est requis</span>";
}elseif(strlen($age) < 16){
    $errors['age'] = "<span style ='color:red;'>Erreur : Vous devez avoir au moin 16ans pour vous inscrir.</span>";
};

// Pour la case à cocher
if(empty($check)){
    $errors['check'] = "<span style='color:red;'> Erreur : Le prénom est requis</span>";
}

?>






<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription avec validation</title>
</head>
<body>
    <form action="" method="POST">
        <label for="lastname">Nom</label>
        <input type="text" id="lastname" name="nom">
        <?= $nom ?>

        <label for="firstname">Prénom</label>
        <input type="text" id="firstname" name="prenom">
        <?= $prenom ?>

        <label for="email">Email</label>
        <input type="text" id="email" name="email">
        <?= $email ?>

        <label for="age">Age</label>
        <input type="number" id="age" name="age">
        <?= $age ?>

        <input type="checkbox" id="check" name="cheeck">
        <label for="check">J'accepte les conditions générales</label>
        <?= $check ?>
        
        <input type="submit" value="Envoyer">
    </form>
</body>
</html>
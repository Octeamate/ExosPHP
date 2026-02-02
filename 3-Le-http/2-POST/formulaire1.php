<?php

if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
    $errorNom = "";
    if(strlen($nom) < 3){
        $errorNom = "Le nom  ne respecte pas les conditions";
    }

    $prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $errorPrenom = "";
    if(strlen($prenom) < 3){
        $errorPrenom = "Le Prénom ne respecte pas les conditions";
    }

    
    $mail = isset($_POST['mail']) ? $_POST['mail'] : '';
    $errorMail = "";
    if(strlen($mail) < 3){
        $errorMail = "Le mail ne respecte pas les conditions";
    }

    $message = isset($_POST['message']) ? $_POST['message'] : '';
    $errorMessage = "";
    if(strlen($message) < 3){
        $errorMessage = "Le message ne respecte pas les conditions";
    }

    if(strlen($message)>10){
        // echo "Bonjour  <strong>$prenom $nom</strong> !";
        // echo "<br>Email: $mail";
        echo "<br>Message: $message";
    } else {
        $errorMessage = "Le message doit contenir plus de 10 caractères.";
    }
    
}



// Rajoutez, un champ email et un champ message au formulaire
// Afficher les informations envoyées par lee formulaire après la soumission uniquement si la longueur du message est supérieure à 10 caractères.

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
            display: flex;
            flex-direction: column;
            width: 200px;
            margin: 50px auto;
        }

        label, input {
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        input {
            padding: 5px;
        }

        input[type="submit"] {
            width: 100px;
            align-self: center;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" placeholder="votre nom"  name="nom">
        <?php echo $errorNom ?>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" placeholder="votre prénom" name="prenom">
        <?php echo $errorPrenom ?>

        <label for="mail">Email</label>
        <input type="email" id="mail" placeholder="votre email" name="mail" required>
        <?php echo $errorMail ?>

        <label for="message">MESSAGE :</label>
        <textarea name="message" id="messaage" placeholder="Entrez du text"  minlength="10"></textarea>
        <?php echo $errorMessage ?>

        <input type="submit" value="Envoyer">
    </form>
</body>
</html>
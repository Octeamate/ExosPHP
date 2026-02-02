<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Échiquier</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
        <!-- votre code ici -->
        <div class="board">
            <?php 
                for($line = 1; $line <= 8; $line++){
                    for($column = 1; $column <=8; $column++){
                        if(($line + $column ) % 2 == 0){
                            echo'<div class="white_tile"></div>';
                        } else {
                            echo '<div class="black_tile"></div>';
                        }
                    }
                };
            ?>
</div>
</body>

</html>
<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Ajouter un thème php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');
            $nom = $_POST['nom'];
            $descriptif = $_POST['description'];
            if (empty($nom) or strlen($nom)>30) {
                exit("<br>Le nom saisi est vide ou non trop long.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<br> La date est : $date_afficher <br>";
            echo "<br>Nom : ".$nom."<br>";
            echo "Description: ".$descriptif."<br>";
            echo "<br>On est content.<br>";

            // connexion

            include 'db.php';
            
            $nom = $_POST['nom'];
            echo "<br> Le nom du thème saisi est : $nom<br>";

            $query_verif = "SELECT idtheme FROM themes WHERE supprime = 1 AND nom = '$nom'";
            $result_verif = mysqli_query($connect, $query_verif);
            if (!$result_verif) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

            if (mysqli_num_rows($result_verif) == 0) {

                $query_insert = "INSERT INTO themes VALUES (NULL, '$nom', 0, '$descriptif')";
                echo "<br>$query_insert<br>";
                // important echo a faire systematiquement, c'est impose !
                $result_insert = mysqli_query($connect, $query_insert);
                if (!$result_insert) {
                    echo "<br>pas bon  ".mysqli_error($connect);
                    exit;
                }
                echo 'Le thème'.' '.'"'.$nom.'"'.' a bien été ajouté !';

            } else {
                while ($row = mysqli_fetch_assoc($result_verif)) {
                    $idtheme = $row['idtheme'];
                    $query_reactiver = "UPDATE themes SET supprime = 0 WHERE idtheme = $idtheme";
                    $result_reactiver = mysqli_query($connect, $query_reactiver);
                    if (!$result_reactiver) {
                        echo "<br>pas bon  ".mysqli_error($connect);
                        exit;
                    }
                    echo 'Le thème #'.$idtheme.' '.'"'.$nom.'"'.' a bien été réactivé !';
                }
            }
            mysqli_close($connect);
        ?>
    </body>
</html>
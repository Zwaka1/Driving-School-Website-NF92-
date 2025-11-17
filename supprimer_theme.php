<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Supprimer un thème php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');
            $idtheme = $_POST['idtheme'];
            if (empty($idtheme)) {
                exit("<br>Le thème saisi est vide ou non valide.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<br> La date du jour est : $date_afficher <br>";
            // echo "<br>ID thème : ".$idtheme."<br>";

            // connexion

            include 'db.php';

            // requêtes

            $query_nom = "SELECT nom from themes WHERE idtheme = '$idtheme'";
            $query_update = "UPDATE `nf92p012`.`themes` SET `supprime` = 1 WHERE `idtheme` = '$idtheme'";

            echo "<br>$query_nom<br>";
            echo "<br>$query_update<br>";

            $result_nom = mysqli_query($connect, $query_nom);
            $result_update = mysqli_query($connect, $query_update);

            if (!$result_nom or !$result_update or mysqli_num_rows($result_nom) == 0) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

             // opérations sur les requêtes

            while ($row = mysqli_fetch_assoc($result_nom)) {
                $nom = $row['nom']; 
            }

            //echo "<br>Thème : ".$nom."<br>";

            echo 'Le thème #'.$idtheme.' '.'"'.$nom.'"'.' a bien été supprimé !';

            mysqli_close($connect);
            // echo "<br>On est content.<br>";
        ?>
    </body>
</html>
<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Ajouter une séance php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récupération des variables

            $date = date("Y-m-d");
            $date_seance = $_POST['date_seance'];
            $idtheme = $_POST['menuChoixTheme'];
            $effectif = $_POST['effectif'];

            // vérifications

            if (empty($date_seance) || !strtotime($date_seance) || $date_seance < $date) {
                exit("<br>La date de la séance saisie est vide ou non valide.<br>");
            }
            
            if (empty($idtheme)) {
                exit("<br>Le thème saisi est vide ou non valide.<br>");
            }

            if (!is_numeric($effectif)) {
                exit("<br>Effectif non saisi ou invalide.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<br> La date du jour est : $date_afficher <br>";
            echo "<br>Date séance : ".$date_seance."<br>";
            echo "<br>ID thème : ".$idtheme."<br>";
            echo "<br>Effectif : ".$effectif."<br>";
            echo "<br>On est content.<br>";

            // connexion

            include 'db.php';

            // requêtes
            
            $query_nom = "SELECT nom FROM themes WHERE idtheme = '$idtheme' AND supprime = 0";
            $query_insert = "INSERT INTO seances VALUES (NULL, '$date_seance', $effectif, $idtheme)";

            echo "<br>$query_nom<br>";
            echo "<br>$query_insert<br>";

            $result_nom = mysqli_query($connect, $query_nom);
            $result_insert = mysqli_query($connect, $query_insert);

            if (!$result_nom or !$result_insert or mysqli_num_rows($result_nom) == 0) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

             // opérations sur les requêtes

            while ($row = mysqli_fetch_assoc($result_nom)) {
                $nom = $row['nom']; 
            }

            echo 'La séance du '.$date_seance.' portant sur le thème #'.$idtheme.' '.'"'.$nom.'"'.' contenant au maximum '.$effectif.' élève(s) a bien été créée !';

            mysqli_close($connect);
        ?>
    </body>
</html>
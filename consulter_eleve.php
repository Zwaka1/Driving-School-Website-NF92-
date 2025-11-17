<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Consulter un élève php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récuperation des variables

            $date = date("Y-m-d");
            $ideleve = $_POST['eleve'];

            // vérifications

            if (empty($ideleve)) {
                exit("<br>L'élève saisi est vide ou invalide.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<div class='affichages'>";
                echo "<br> La date du jour est : $date_afficher <br>";
                echo "<br>Ideleve : ".$ideleve."<br>";
            echo "</div>";
            echo "<br>On est content.<br>";


            // connexion
            
            include 'db.php';

            // requêtes

            $query = "SELECT * FROM eleves WHERE ideleve = $ideleve";
        
            // echo "<br>$query<br>";
        
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }
                        
            // opérations sur les requêtes
            ?>
            <table border='1'>
                <tr>
                    <th>Identifiant élève</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de naissance</th>
                    <th>Date d'inscription</th>
                </tr>
                <tr>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<td align='CENTER'>".$row['ideleve']."</td>";
                        echo "<td align='CENTER'>".$row['nom']."</td>";
                        echo "<td align='CENTER'>".$row['prenom']."</td>";
                        echo "<td align='CENTER'>".$row['dateNaiss']."</td>";
                        echo "<td align='CENTER'>".$row['dateInscription']."</td>";
                    }
                echo "</tr>";
                echo "</table>";

            mysqli_close($connect);
        ?>
    </body>
</html>
<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Ajouter un élève php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récuperation des variables

            $date = date("Y-m-d");
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $date_naissance = $_POST['date_naissance'];
            $choix = $_POST['choix'];

            // vérifications

            if (empty($nom) or strlen($nom)>30) {
                exit("<br>Le nom saisi est vide ou trop long.<br>");
            }

            if (empty($prenom) or strlen($prenom)>30) {
                exit("<br>Le prénom saisi est vide ou trop long.<br>");
            }

            if (empty($date_naissance) || !strtotime($date_naissance)) {
                exit("<br>La date de naissance saisie est vide ou non valide.<br>");
            }
            $date_afficher = date("Y\-m\-d");
            echo "<div class='affichages'>";
                echo "<br> La date du jour est : $date_afficher <br>";
                echo "<br>Nom : ".$nom."<br>";
                echo "Prénom : ".$prenom."<br>";
                echo "Date de naissance : ".$date_naissance."<br>";
            echo "</div>";
            // echo "<br>On est content.<br>";


            if ($choix == "oui") {

                // connexion
                
                include 'db.php';

                // requêtes

                $query = "INSERT INTO eleves VALUES (NULL, '$nom', '$prenom', '$date_naissance','$date')";
            
                // echo "<br>$query<br>";
            
                $result = mysqli_query($connect, $query);

                echo "Élève ajouté(e).";

                // opérations sur les requêtes

                if (!$result) {
                    echo "<br>pas bon  ".mysqli_error($connect);
                    exit;
                }
                mysqli_close($connect);

            } else {
                echo "Élève non ajouté(e).";
            }
        ?>
    </body>
</html>
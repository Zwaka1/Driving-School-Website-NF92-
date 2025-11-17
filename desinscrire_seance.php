<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Inscrire un élève php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récupération des variables

            $date = date("Y-m-d");
            $idseance = $_POST['menuChoixSeance'];

            // vérifications

            if (empty($idseance)) {
                exit("<br>La séance saisie est vide ou invalide.<br>");
            }


            $date_afficher = date("Y\-m\-d");
            echo "<br> La date du jour est : $date_afficher <br>";
            echo "<br>Id séance : ".$idseance."<br>";
            echo "<br>On est content.<br>";

            // connexion

            include 'db.php';

            // requêtes :

            // récupération de idseance et nb de la BDD pour rafraichir les infos

            $query_inscription = "SELECT COUNT(*) AS nb FROM inscription WHERE idseance = $idseance";

            // récupération des infos sur la séance

            $query_seance = "SELECT * FROM seances WHERE idseance = $idseance";

            $result_inscription = mysqli_query($connect, $query_inscription);
            if (!$result_inscription) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

            $result_seance = mysqli_query($connect, $query_seance);
            if (!$result_seance) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

            // opérations sur les requêtes :

            // insertion dans la base de données

            while ($row = mysqli_fetch_assoc($result_inscription)) {
                $nb = $row['nb'];
            }

            while ($row = mysqli_fetch_assoc($result_seance)) {
                $date_seance = $row['DateSeance']; 
                $effectif = $row['EffMax']; 
            }

            $options_choisies = array_filter($_POST['menuChoixEleve']);  // envlever les options value="" car sinon elles interfèrent avec le count
            $save_array = [];

            if (!empty($options_choisies) && (count($options_choisies) <= ($effectif - $nb))) {  

                foreach ($options_choisies as $element) {  // boucle sur la liste d'élèves

                    $query_affich = "SELECT nom, prenom FROM eleves WHERE ideleve = '$element'";  // récuperation des noms et prénoms
                    $result_affich = mysqli_query($connect, $query_affich);
                    if (!$result_affich) {
                        echo "<br>pas bon  ".mysqli_error($connect);
                        exit;
                    }
                    while ($row = mysqli_fetch_assoc($result_affich)) {
                        $save_array[] = $row;
                    } 
                    

                    $query_verif = "SELECT * FROM inscription WHERE ideleve = $element AND idseance = $idseance";  // vérification que les élèves ne sont pas déjà inscrits
                    $result_verif = mysqli_query($connect, $query_verif);
                    if (!$result_verif) {
                        echo "<br>pas bon  ".mysqli_error($connect);
                        exit;
                    }
                    if (mysqli_num_rows($result_verif) != 0) {
                        echo "<br>Un ou plusieurs élèves déjà inscrits dans cette séance.".mysqli_error($connect);
                        ?>
                        <form action='inscription_eleve.php' method='post'>
                            <tr align="CENTER">
                                <td>
                                    <input type="submit" value="Réinscrire des élèves">
                                </td>
                            </tr>
                        </form>
                        <?php
                        exit;
                    }

                    $query_insert = "INSERT INTO inscription VALUES (".$idseance.", ".$element. ", NULL)";  // insertion
                    $result_insert = mysqli_query($connect, $query_insert);
                    if (!$result_insert) {
                        echo "<br>pas bon  ".mysqli_error($connect);
                        exit;
                    }
                } 
            } else {
                exit("<br>Les élèves choisis sont vides, invalides ou dépassent l'effectif maximal de la séance.<br>");
            }
            

            // affichage des informations

            $count = 0;
            echo "Les élèves suivants : ";
            foreach ($save_array as $element) {
                echo $element['nom']." ".$element['prenom'].", ";
                $count += 1;
            }
            echo "ont bien été inscrits dans la séance du ".$date_seance.". Il reste ".$effectif - ($nb + $count)." place(s)";



            mysqli_close($connect);
        ?>
        <form action='inscription_eleve.php' method='post'>
            <tr align="CENTER">
                <td>
                    <input type="submit" value="Réinscrire des élèves">
                </td>
            </tr>
        </form>
    </body>
</html>
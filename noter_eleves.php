<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Noter élèves php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récupération des variables

            $date = date("Y-m-d");
            
            $idseance = $_POST['idseance'];

            // vérifications

            if (empty($idseance)) {
                exit("<br>La séance saisie est vide ou invalide.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<br> La date du jour est : $date_afficher <br>";
            echo "<br> Idseance : $idseance <br>";
            echo "<br>On est content.<br>";
            
            // connexion

            include 'db.php';

            // requêtes
            
            $fautes = array_filter($_POST['note'], function($value) {
                return $value !== '';
            });  // envlever les options vides sauf 0 (d'où la fonction callback) car sinon elles interfèrent avec le count
            $array_length_fautes = count($fautes);
            $ids = array_filter($_POST['ids']);  // envlever les options vides car sinon elles interfèrent avec le count
            $array_length_ids = count($ids);

            if (!empty($fautes)) {  

                if ($array_length_fautes == $array_length_ids) {

                    echo "Notes modifiées : ";

                    for ($i = 0; $i < $array_length_fautes; $i++) {  // boucle sur la liste de fautes et ideleve

                        if (!is_numeric($fautes[$i]) or $fautes[$i] > 40 or $fautes[$i] < 0) {
                            exit("<br>Le nombre de fautes saisi est vide ou invalide.<br>");
                        } else {
                            $query_update = "UPDATE inscription SET note = (40-$fautes[$i]) WHERE inscription.ideleve = $ids[$i] AND idseance = $idseance";
                            $query_nom = "SELECT nom, prenom FROM eleves WHERE ideleve = $ids[$i]";
                            $result_update = mysqli_query($connect, $query_update);
                            $result_nom = mysqli_query($connect, $query_nom);

                            if (!$result_nom or !$result_update or mysqli_num_rows($result_nom) == 0) {
                                echo "<br>pas bon  ".mysqli_error($connect);
                                exit;
                            }
                            while ($row = mysqli_fetch_assoc($result_nom)) {
                                $nom = $row['nom'];
                                $prenom = $row['prenom'];
                            }
                            echo "#".$ids[$i]." $nom $prenom : ".(40-$fautes[$i])."/40, ";
                        }
                    }
                } else {
                    exit("Erreur");
                }
                
            } else {
                exit("<br>Les données entrées sont invalides.<br>");
            }

            mysqli_close($connect);
        ?>
    </body>
</html>
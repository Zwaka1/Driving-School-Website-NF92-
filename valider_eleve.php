<html>
    <head>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Valider élève php</h1>
        <?php
        date_default_timezone_set('Europe/Paris');
        $date = date("Y-m-d");
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $date_naissance = $_POST['date_naissance'];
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
        echo "<br> La date du jour est : $date_afficher <br>";

        // connexion

        include 'db.php';

        // requêtes
        
        $query_verif = "SELECT * FROM eleves WHERE nom = '$nom' AND prenom = '$prenom'";

        // echo "<br>$query_verif<br>";

        $result_verif = mysqli_query($connect, $query_verif);

        if (!$result_verif) {
            echo "<br>pas bon  ".mysqli_error($connect);
            exit;
        }


        // opérations sur les requêtes

        ?>

        <form action="ajouter_eleve.php" method="post">
            <input type="hidden" name="nom" value="<?php echo $nom ?>">
            <input type="hidden" name="prenom" value="<?php echo $prenom ?>">
            <input type="hidden" name="date_naissance" value="<?php echo $date_naissance ?>">

        <?php
        
        if (mysqli_num_rows($result_verif) != 0) {
            echo $nom.' '.$prenom.' a été trouvé(e) dans la base de données.<br>';
            ?>
            Êtes-vous sûr de vouloir inscrire cet élève ?
            <form action="ajouter_eleve.php" method="post">
                <table>
                    <tr>
                        <td align="RIGHT">
                            <label for="oui">Oui</label>
                            <input type="radio" name="choix" value="oui">
                        </td>
                    </tr>
                    <tr>
                        <td align="RIGHT">
                            <label for="oui">Non</label>
                            <input type="radio" name="choix" value="non" checked required>
                        </td>
                    </tr>
                    <tr>
                        <td align="CENTER">
                            <input type="submit" value="Envoyer">
                        </td>
                    </tr>
                </table>
            </form>
            <?php
            } else {
            ?>
            <form action="ajouter_eleve.php" method="post">
            <table>
                <tr>
                    <td align="RIGHT">
                        Êtes vous sûr de vouloir inscrire <?php echo $nom.' '.$prenom. ' né(e) le '.$date_naissance.' ?' ?> Appuyez sur le bouton ci-dessous pour confirmer.<br>
                    </td>
                </tr>
                <tr align="Center">
                    <td>
                        <input type="hidden" name="choix" value="oui">
                        <input type="button" value="Retour" onclick="history.back()"/> 
                        <input type="submit" value="Confirmer">
                    </td>
                </tr>
            </table>
        </form>
        <?php
        }
        ?>
        
    </body>
</html>
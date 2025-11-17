<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1> Ajout d'une séance php</h1>
        <form action='ajouter_seance.php' method='post'>
            <table>
                <tr>
                    <td align="RIGHT">
                        <label for="date_seance">Sélectionnez la date prévue de la seánce : </label>
                        <input type="date" name="date_seance" min="<?php echo date("Y\-m\-d") ?>" id="date_seance" required>
                    </td>
                </tr>
                <tr>
                    <td align='RIGHT'>
                        Choississez le thème de la séance : 
                        <?php

                        // connexion

                        include 'db.php';

                        // requêtes

                        $query = "SELECT idtheme, nom from themes WHERE supprime = 0";

                        //echo "<br>".$query."<br>";

                        $result = mysqli_query($connect , $query);

                        if (!$result) {
                            echo "<br>pas bon  ".mysqli_error($connect);
                            exit;
                        }

                        // opérations sur les requêtes

                        ?>
                        <SELECT name='menuChoixTheme' size='4' >
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            $idtheme = $row['idtheme'];
                            $nom = $row['nom']; 
                            ?>
                            <option value="<?php echo $idtheme; ?>"><?php echo "Thème #".$idtheme." : ". $nom; ?></option><?php
                            }

                        mysqli_close($connect);
                        ?>
                        </SELECT>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="eff">Entrez l'effectif maximal d'élèves dans cette séance : </label>
                        <input type="number" name="effectif" id="eff" min="0" required>
                    </td>
                </tr>
                <tr>
                    <td align="center">
                        <input type="submit" value="Enregistrer la séance">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
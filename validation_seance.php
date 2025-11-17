<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1> Validation d'une séance php</h1>
        <form action='valider_seance.php' method='post'>
            <table>
                <tr>
                    <td align='RIGHT'>
                        <?php

                        // connexion

                        include 'db.php';

                        // requêtes

                        $query_seances = "SELECT seances.*, themes.idtheme, themes.nom, themes.descriptif FROM seances INNER JOIN themes ON seances.Idtheme = themes.idtheme WHERE themes.supprime = 0 AND DateSeance < CURDATE()";
                    
                        //echo "<br>".$query_seances."<br>";

                        $result_seances = mysqli_query($connect , $query_seances);


                        if (!$result_seances) {
                            echo "<br>pas bon  ".mysqli_error($connect);
                            exit;
                        }

                        // opérations sur les requêtes

                        ?>
                        <label for="seance">Choississez la séance à valider : </label>
                        <SELECT name='menuChoixSeance' id="seance" size='4' required>
                        <option value="">--Pas de séance choisie--</option>
                        <?php
                        while ($row = mysqli_fetch_assoc($result_seances)) {
                            $idseance = $row['idseance'];
                            $DateSeance = $row['DateSeance'];
                            $Idtheme = $row['Idtheme'];
                            $nom_theme = $row['nom'];
                            $descriptif = $row['descriptif'];
                            ?>
                            <option value="<?php echo $idseance; ?>"><?php echo "Séance #".$idseance." : ". $DateSeance
                            ." -- Thème #".$Idtheme." : ".$nom_theme." -- Descriptif : ".$descriptif; ?></option>
                            <?php
                            }
                        ?>
                        </SELECT>
                    </td>
                </tr>
                <?php          
                mysqli_close($connect);
                ?>
                <tr>
                    <td align="center">
                        <input type="submit" value="Envoyer">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
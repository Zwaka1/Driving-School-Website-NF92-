<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1> Consultation d'un élève php</h1>
        <form action='visualiser_calendrier_eleve.php' method='post'>
            <table>
                <tr>
                    <td align='RIGHT'>
                        <?php

                        // connexion

                        include 'db.php';

                        // requêtes

                        $query_eleves = "SELECT * from eleves";


                        //echo "<br>".$query_eleves."<br>";

                        $result_eleves = mysqli_query($connect , $query_eleves);


                        if (!$result_eleves) {
                            echo "<br>pas bon  ".mysqli_error($connect);
                            exit;
                        }

                        // opérations sur les requêtes

                        ?>
                        <label for="eleve">Choississez l'élève dont vous voulez visualiser le calendrier : </label>
                        <SELECT name='eleve' id="eleve" size='4' required>
                        <option value="">--Pas d'élève choisi--</option>
                        <?php
                        while ($row = mysqli_fetch_assoc($result_eleves)) {
                            $ideleve = $row['ideleve'];
                            $nom = $row['nom']; 
                            $prenom = $row['prenom'];
                            ?>
                            <option value="<?php echo $ideleve; ?>"><?php echo "Élève #".$ideleve." : ".$nom." ".$prenom; ?></option><?php
                            }
                            mysqli_close($connect);
                            ?>
                        </SELECT>
                    </td>
                </tr>
                <tr>
                    <td align="center">
                        <input type="submit" value="Consulter">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
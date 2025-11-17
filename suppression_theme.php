<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Suppression d'un thème php</h1>
        <form action='supprimer_theme.php' method='post'>
            <table>
                <tr>
                    <td align='RIGHT'>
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
                        <label for="themes">Choississez le thème à supprimer : </label>
                        <SELECT name='idtheme' id='themes' required>
                        <option value="">--Pas de thème choisi--</option>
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
                    <td align="center">
                        <input type="submit" value="Envoyer">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
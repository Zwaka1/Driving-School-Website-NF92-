<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1> Valider une séance php</h1>
        <form action='noter_eleves.php' method='post'>
            <table>
                <tr>
                    <td align='RIGHT'>
                        <?php
                        $idseance = $_POST['menuChoixSeance'];

                        // vérifications

                        if (empty($idseance)) {
                            exit("<br>La séance saisie est vide ou invalide.<br>");
                        }

                        // connexion

                        include 'db.php';

                        // requêtes

                        $query_eleves = "SELECT inscription.ideleve, nom, prenom, note from inscription INNER JOIN eleves ON inscription.ideleve = eleves.ideleve WHERE idseance ='$idseance'";

                        //echo "<br>".$query_eleves."<br>";

                        $result_eleves = mysqli_query($connect , $query_eleves);


                        if (!$result_eleves) {
                            echo "<br>pas bon  ".mysqli_error($connect);
                            exit;
                        }

                        // opérations sur les requêtes
                        ?>
                        Entrez le nombre de fautes des élèves :
                        <?php
                        while ($row = mysqli_fetch_assoc($result_eleves)) {
                            $note = $row['note'];
                            ?>
                            <label for="note"><?php echo "<tr><td align='RIGHT'>#".$row['ideleve']." ".$row['nom']." ".$row['prenom']." : "; ?></label>
                            <input type="number" name="note[]" id="note" min="0" max="40" placeholder='<?php
                            if (is_null($note)) {
                                echo "Pas encore noté";
                            } else {
                                echo "Note actuelle : $note";
                            }
                            ?>' required>
                            <input type="hidden" name="ids[]" value="<?php echo $row['ideleve']; ?>">
                            <?php
                            echo "</td></tr>";
                        }
                        ?>
                        <tr>
                            <td align="CENTER">
                                <input type="hidden" name="idseance" value="<?php echo $idseance;?>">
                            </td>
                        </tr>
                        <tr>
                            <td align="CENTER">
                                <input type="submit" value="Enregister les fautes">
                            </td>
                        </tr>
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1> Inscription d'un élève php</h1>
        <form action='inscrire_eleve.php' method='post'>
            <table>
                <tr>
                    <td align='RIGHT'>
                        <?php

                        // connexion

                        include 'db.php';

                        // requêtes

                        $query_seances = "SELECT temp.*, nb_eleves.nb\n"  // temp, nb_eleves = alias des tables temporaires qu'on va construire par la suite
                        . "FROM (\n"
                        . "    SELECT seances.*, themes.nom, themes.descriptif\n"  // toute la table seance juxtaposée avec les colonnes nom et descriptif de themes                    
                        . "    FROM seances INNER JOIN themes \n"  // jointure interne entre seances et themes
                        . "    ON seances.Idtheme = themes.idtheme \n"  // condition de jointure mettant en relation l'I/idtheme de seance et celui de themes pour obtenir les infos du thème
                        . "    WHERE themes.supprime = 0\n"  // filtre par les thèmes actifs
                        . ") AS temp\n"  // temp = alias de cette table qu'on vient d'obtenir
                        . "JOIN (\n"  // jointure avec la table contenant le noombre d'élèves par séance
                        . "    SELECT seances.idseance, COUNT(inscription.idseance) AS nb \n"  // juxtaposition de idseance et nb qui est le nombre d'élèves dans la même séance
                        . "    FROM seances \n"
                        . "    LEFT JOIN inscription\n" // LEFT JOIN pour que les séances pas encore utilisées dans la table inscription apparaissent
                        . "    ON seances.idseance = inscription.idseance\n"  // condition de jointure mettant en relation les séances des deux tables
                        . "    GROUP BY idseance\n"  // on regroupe les mêmes séances ensemble
                        . ") AS nb_eleves\n"  // nb_eleves = alias de cette table qu'on vient d'obtenir
                        . "ON temp.idseance = nb_eleves.idseance WHERE nb_eleves.nb < temp.EffMax AND temp.DateSeance >= CURDATE()";
                        //  condition de jointure entre la table temp et nb_eleves et condition permettant d'obtenir que les séances ayant au moins un place libre
                        // puis une condition permettant d'obtenir que les séances dans le futur

                        // le résultat est une table contenant idseance, DateSeance, EffMax, Idtheme, nom, descriptif, nb
                        

                        $query_eleves = "SELECT * from eleves";


                        //echo "<br>".$query_seances."<br>";
                        //echo "<br>".$query_eleves."<br>";

                        $result_seances = mysqli_query($connect , $query_seances);
                        $result_eleves = mysqli_query($connect , $query_eleves);


                        if ((!$result_seances) or (!$result_eleves)) {
                            echo "<br>pas bon  ".mysqli_error($connect);
                            exit;
                        }

                        // opérations sur les requêtes

                        ?>
                        <label for="seance">Choississez la séance : </label>
                        <SELECT name='menuChoixSeance' id="seance" size='4' required>
                        <option value="">--Pas de séance choisie--</option>
                        <?php
                        while ($row = mysqli_fetch_assoc($result_seances)) {
                            $idseance = $row['idseance'];
                            $DateSeance = $row['DateSeance'];
                            $EffMax = $row['EffMax'];
                            $Idtheme = $row['Idtheme'];
                            $nom_theme = $row['nom'];
                            $descriptif = $row['descriptif'];
                            $nb = $row['nb'];
                            ?>
                            <option value="<?php echo $idseance; ?>"><?php echo "Séance #".$idseance." : ". $DateSeance." -- Nombre de places restantes : "
                            .$EffMax - $nb." -- Thème #".$Idtheme." : ".$nom_theme." -- Descriptif : ".$descriptif; ?></option>
                            <?php
                            }
                        ?>
                        </SELECT>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="eleve">Choississez les élèves à inscrire : </label>
                        <SELECT name='menuChoixEleve[]' multiple="multiple" id="eleve" size='4' required>
                        <option value="">--Pas d'élèves choisis--</option>
                        <?php
                        while ($row = mysqli_fetch_assoc($result_eleves)) {
                            $ideleve = $row['ideleve'];
                            $nom_eleve = $row['nom']; 
                            $prenom = $row['prenom'];
                            ?>
                            <option value="<?php echo $ideleve; ?>"><?php echo "Élève #".$ideleve." : ".$nom_eleve." ".$prenom; ?></option><?php
                            }
                            mysqli_close($connect);
                            ?>
                        </SELECT>
                    </td>
                </tr>
                <tr>
                    <td align="center">
                        <input type="submit" value="Inscrire">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
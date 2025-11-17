<html>
    <head>
        <meta charset="UTF-8" />
    </head>
    <body>
    <h1>Consulter un élève php</h1>
        <?php
            date_default_timezone_set('Europe/Paris');

            // récuperation des variables

            $date = date("Y-m-d");
            $ideleve = $_POST['eleve'];

            // vérifications

            if (empty($ideleve)) {
                exit("<br>L'élève saisi est vide ou invalide.<br>");
            }

            $date_afficher = date("Y\-m\-d");
            echo "<div class='affichages'>";
                echo "<br> La date du jour est : $date_afficher <br>";
                echo "<br>Ideleve : ".$ideleve."<br>";
            echo "</div>";
            echo "<br>On est content.<br>";


            // connexion
            
            include 'db.php';

            // requêtes

            $query_verif = "SELECT ideleve FROM eleves WHERE ideleve = $ideleve";
            $result_verif = mysqli_query($connect, $query_verif);

            if (!$result_verif) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }

            if (mysqli_num_rows($result_verif) == 0) {
                exit("Élève invalide");
                // mettre boutton retour ici
            }

            $query = "SELECT scs.*\n"  // scs = alias de la table qu'on va utiliser par la suite
            . "FROM (\n"
            . "    SELECT temp.*, nb_eleves.nb\n"  // temp, nb_eleves = alias des tables temporaires qu'on va construire par la suite
            . "    FROM (\n"
            . "        SELECT seances.*, themes.nom, themes.descriptif\n"  // toute la table seance juxtaposée avec les colonnes nom et descriptif de themes
            . "        FROM seances\n"
            . "        INNER JOIN themes\n"  // jointure interne entre seances et themes
            . "        ON seances.Idtheme = themes.idtheme\n"  // condition de jointure mettant en relation l'I/idtheme de seance et celui de themes pour obtenir les infos du thème
            . "        WHERE themes.supprime = 0\n"  // filtre par les thèmes actifs
            . "    ) AS temp\n"  // temp = alias de cette table qu'on vient d'obtenir
            . "    JOIN (\n"  // jointure avec la table contenant le noombre d'élèves par séance
            . "        SELECT seances.idseance, COUNT(inscription.idseance) AS nb\n"  // juxtaposition de idseance et nb qui est le nombre d'élèves dans la même séance
            . "        FROM seances\n"  // LEFT JOIN pour que les séances pas encore utilisées dans la table inscription apparaissent
            . "        LEFT JOIN inscription\n"  // condition de jointure mettant en relation les séances des deux tables
            . "        ON seances.idseance = inscription.idseance\n"  // on regroupe les mêmes séances ensemble
            . "        GROUP BY seances.idseance\n"  // nb_eleves = alias de cette table qu'on vient d'obtenir
            . "    ) AS nb_eleves\n"
            . "    ON temp.idseance = nb_eleves.idseance\n"
            . "    WHERE nb_eleves.nb < temp.EffMax\n"
            . "    AND temp.DateSeance > CURDATE()\n"  //  condition de jointure entre la table temp et nb_eleves et condition permettant d'obtenir que les séances ayant au moins 
            // une place libre puis une condition permettant d'obtenir que les séances dans le futur
            . ") AS scs\n"  // scs = alias de cette table qu'on vient d'obtenir contentant les colonnes de seances et nom, descriptif, nb
            . "LEFT JOIN inscription\n"  // LEFT JOIN car on veut retourner les colonnes qui ne correspondent pas (NULL) aussi
            . "ON scs.idseance = inscription.idseance AND inscription.ideleve = $ideleve\n"  // condition de jointure mettant en relation scs et inscription sur ideleve
            . "WHERE inscription.idseance IS NULL";  // filtrage par les colonnes qui ne se trouvent dans une table mais par l'autre suite au LEFT JOIN


            // echo "<br>$query<br>";
        
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<br>pas bon  ".mysqli_error($connect);
                exit;
            }


            // opérations sur les requêtes


            if (mysqli_num_rows($result) == 0) {
                echo "Aucune séance à laquelle assister.";
                // mettre boutton retour ici
            } else {
                ?>
                <table border='1'>
                    <tr>
                        <th>Identifiant séance</th>
                        <th>Date de la séance</th>
                        <th>Effectif maximal</th>
                        <th>Identifiant thème</th>
                        <th>Nom du thème</th>
                        <th>Descriptif du thème</th>
                        <th>Nombre de places disponibles</th>
                    </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td align='CENTER'>".$row['idseance']."</td>";
                            echo "<td align='CENTER'>".$row['DateSeance']."</td>";
                            echo "<td align='CENTER'>".$row['EffMax']."</td>";
                            echo "<td align='CENTER'>".$row['Idtheme']."</td>";
                            echo "<td align='CENTER'>".$row['nom']."</td>";
                            echo "<td align='CENTER'>".$row['descriptif']."</td>";
                            echo "<td align='CENTER'>".$row['EffMax'] - $row['nb']."</td>";
                            echo "</tr>";
                        }
                echo "</table>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>
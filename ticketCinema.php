<html>
    <head>
        <title>Demande de ticket de ciné</title>
    </head>
    <body>
        <h1>Demande de ticket de ciné</h1>
        <form action="ResultatCine.php" method="post">
            <label for="jourSemaine">Jour de la semaine :</label>
            <select id="jourSemaine" name="jourSemaine" required>
                <option value="Lundi">Lundi</option>
                <option value="Mardi">Mardi</option>
                <option value="Mercredi">Mercredi</option>
                <option value="Jeudi">Jeudi</option>
                <option value="Vendredi">Vendredi</option>
                <option value="Samedi">Samedi</option>
                <option value="Dimanche">Dimanche</option>
            </select><br><br>


            <label for="heure">Jour de la semaine :</label>
            <input type="time" name="heure" value="11:10"><br><br>


            <label for="situation">Choississsez votre situation :</label>
            <select id="situation" name="situation" required>
                <option value="EOM">Etudiant ou mineur</option>
                <option value="TR">Tarif reduit</option>
                <option value="TSCE">Tarif spécial C.E.</option>
                <option value="TP">Tarif plein</option>
            </select><br><br>


            <label for="3D">Film en 3D :</label>
            <select id="3D" name="3D" required>
                <option value="oui">Oui</option>
                <option value="non">Non</option>
            </select><br><br>


            <Label for="Coupon">Avez-vous un coupon de réduction ?</Label>
            <select id="Coupon" name="Coupon" required>
                <option value="oui">Oui</option>
                <option value="non">Non</option>    
            </select><br><br>
           
            <input type="submit" value="Calculer le tarif">
        </form>
</html>

Réponse - fichier : ResultatCine.php
<?php


$jourSemaine = $_REQUEST["jourSemaine"];
$heure = $_REQUEST["heure"];
$situation = $_REQUEST["situation"];
$film3D = $_REQUEST["3D"];
$coupon = $_REQUEST["Coupon"];




if($jourSemaine == "Lundi")
    $tarif = 5.2;
elseif($heure == "11:10")
    $tarif = 5.2;
else{
    switch ($situation) {
        case "EOM":
            $tarif = 5.9;
            break;
        case "TR":
            $tarif = 6.9;
            break;
        case "TSCE":
            $tarif = 5.2;
            break;
        default:
        case "TP":
            $tarif = 8.7;
            break;
    }  
}


if($film3D == "oui")
    $tarif += 1.5;


if($coupon == "oui" && $situation != "TSCE")
    $tarif -= 1;    
?>
<html>
    <head>
        <title>Tarif cinéma</title>
    </head>
    <body>
        <h1>Tarif cinéma</h1>
        <p>Rappel du ticket :</p>
        <?php
            // Libellés lisibles pour la situation
            $labelsSituation = [
                "EOM" => "Étudiant ou mineur",
                "TR" => "Tarif réduit",
                "TSCE" => "Tarif spécial C.E.",
                "TP" => "Tarif plein",
            ];
            $situationLibelle = isset($labelsSituation[$situation]) ? $labelsSituation[$situation] : $situation;
        ?>
        <ul>
            <li>Jour : <?php echo htmlspecialchars($jourSemaine); ?></li>
            <li>Heure : <?php echo htmlspecialchars($heure); ?></li>
            <li>Situation : <?php echo htmlspecialchars($situationLibelle); ?></li>
            <li>Film en 3D : <?php echo ($film3D === 'oui') ? 'Oui' : 'Non'; ?></li>
            <li>Coupon de réduction : <?php echo ($coupon === 'oui') ? 'Oui' : 'Non'; ?></li>
        </ul>
        <p>Le tarif de votre place de cinéma est de : <?php echo $tarif ?> € </p>
        <a href="DemandeCine.php"> Recommencer un calcul </a>
    </body>
    </html>

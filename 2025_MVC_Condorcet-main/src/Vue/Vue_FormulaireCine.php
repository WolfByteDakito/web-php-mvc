<?php
namespace App\Vue;
class Vue_FormulaireCine
{

static function donneHTML($jourSemaine = "lundi", $situation = "EOM", $film3D = "non", $coupon = "non", $heure = "11:10"): string
{
    $str = " <h1>Demande de ticket de ciné</h1>
    <form action='ResultatCine.php' method='post'>
        <label for='heures'>Jour de la semaine</label>
            <select name='jourSemaine' id='heures'>
                <option value='lundi'";
    if ($jourSemaine == 'lundi')
        $str .= " selected";
    $str .= ">Lundi</option>
                <option value='mardi'";
    if ($jourSemaine == 'mardi')
        $str .= " selected";
    $str .= ">Mardi</option>
                <option value='mercredi'";
    if ($jourSemaine == 'mercredi')
        $str .= " selected";
    $str .= ">Mercredi</option>
                <option value='jeudi'";
    if ($jourSemaine == 'jeudi')
        $str .= " selected";
    $str .= ">Jeudi</option>
                <option value='vendredi'";
    if ($jourSemaine == 'vendredi')
        $str .= " selected";
    $str .= ">Vendredi</option>
                <option value='samedi'";
    if ($jourSemaine == 'samedi')
        $str .= " selected";
    $str .= ">Samedi</option>
            </select>
        <br><br>

        <label for='heure'>Heure de la séance :</label>
        <input type='time' name='heure' value='$heure'><br><br>

        <label for='situation'>Choisissez votre situation :</label>
        <select id='situation' name='situation' required>
            <option value='EOM'";
    if ($situation == 'EOM')
        $str .= " selected";
    $str .= ">Etudiant ou mineur</option>
            <option value='TR'";
    if ($situation == 'TR')
        $str .= " selected";
    $str .= ">Tarif réduit</option>
            <option value='TSCE'";
    if ($situation == 'TSCE')
        $str .= " selected";
    $str .= ">Tarif spécial C.E.</option>
            <option value='TP'";
    if ($situation == 'TP')
        $str .= " selected";
    $str .= ">Tarif plein</option>
        </select><br><br>

        <label for='3D'>Film en 3D :</label>
        <select id='3D' name='3D' required>
            <option value='oui'";
    if ($film3D == 'oui')
        $str .= " selected";
    $str .= ">Oui</option>
            <option value='non'";
    if ($film3D == 'non')
        $str .= " selected";
    $str .= ">Non</option>
        </select><br><br>

        <label for='Coupon'>Avez-vous un coupon de réduction ?</label>
        <select id='Coupon' name='Coupon' required>
            <option value='oui'";
    if ($coupon == 'oui')
        $str .= " selected";
    $str .= ">Oui</option>
            <option value='non'";
    if ($coupon == 'non')
        $str .= " selected";
    $str .= ">Non</option>
        </select><br><br>

        <button type='submit'>Calculer le tarif</button>
    </form>";

    return $str;
}

}
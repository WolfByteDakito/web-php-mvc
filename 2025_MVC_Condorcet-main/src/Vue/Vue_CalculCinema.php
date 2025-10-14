<?php
namespace App\Vue;
class Vue_CalculCinema
{

    static function donneHTML($tarif): string
    {
        return "<h1>Tarif cinéma</h1>
        <p>Le tarif de votre place de cinéma est de : <?php echo $tarif ?> € </p>";
    }
}
<?php

namespace App\Controleur;

use App\Vue\Vue_BasDePage;
use App\Vue\Vue_CalculAuto;
use App\Vue\Vue_CalculImc;
use App\Vue\Vue_CalculCinema;
use App\Vue\Vue_Entete;
use App\Vue\Vue_FormulaireAuto;
use App\Vue\Vue_FormulaireIMC;
use App\Vue\Vue_FormulaireCine;
use AppendIterator;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use function App\Vue\donneBaseDePage;
use function App\Vue\donneEntete;

class Controleur_Cine
{
    public function cineAccueil(Request $request, Response $response, array $args): Response
    {
        //Il a cliqué sur changer Mot de passe. Cas pas fini
        $strHtml = Vue_Entete::donneHTML() .
            Vue_FormulaireCine::donneHTML() .
            Vue_BasDePage::donneHTML();


        $response->getBody()->write($strHtml);
        return $response;

    }

    public function cineReponse(Request $request, Response $response, array $args): Response
    {
        $jourSemaine = $_REQUEST["jourSemaine"];
        $heure = $_REQUEST["heure"];
        $situation = $_REQUEST["situation"];
        $film3D = $_REQUEST["3D"];
        $coupon = $_REQUEST["Coupon"];




        if ($jourSemaine == "Lundi")
            $tarif = 5.2;
        elseif ($heure == "11:10")
            $tarif = 5.2;
        else {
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


        if ($film3D == "oui")
            $tarif += 1.5;


        if ($coupon == "oui" && $situation != "TSCE")
            $tarif -= 1;

        $strHtml = Vue_Entete::donneHTML() .
            Vue_CalculCinema::donneHTML($tarif) .
            Vue_FormulaireCine::donneHTML($jourSemaine, $situation, $film3D, $coupon, $heure) .
            Vue_BasDePage::donneHTML();


        $response->getBody()->write($strHtml);
        return $response;

    }

}

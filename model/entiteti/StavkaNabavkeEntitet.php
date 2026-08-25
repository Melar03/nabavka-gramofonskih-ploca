<?php

require_once __DIR__ . "/PlocaEntitet.php";

class StavkaNabavkeEntitet
{
    public $IDStavke;
    public $IDNabavke;
    public $Ploca;
    public $Kolicina;
    public $Cena;

    public function __construct($Ploca = null, $Kolicina = 0, $Cena = 0, $IDStavke = null, $IDNabavke = null)
    {
        $this->IDStavke = $IDStavke;
        $this->IDNabavke = $IDNabavke;
        $this->Ploca = $Ploca;
        $this->Kolicina = $Kolicina;
        $this->Cena = $Cena;
    }

    public function DajUkupno()
    {
        return $this->Kolicina * $this->Cena;
    }

    public static function IzRedaBaze($red)
    {
        $ploca = new PlocaEntitet(
            isset($red["KataloskiBroj"]) ? $red["KataloskiBroj"] : "",
            isset($red["NazivAlbuma"]) ? $red["NazivAlbuma"] : "",
            isset($red["Izvodjac"]) ? $red["Izvodjac"] : "",
            isset($red["OznakaZanra"]) ? $red["OznakaZanra"] : "",
            isset($red["NazivFajlaSlike"]) ? $red["NazivFajlaSlike"] : "",
            isset($red["Izdavac"]) ? $red["Izdavac"] : "",
            isset($red["GodinaIzdanja"]) ? $red["GodinaIzdanja"] : ""
        );

        return new StavkaNabavkeEntitet(
            $ploca,
            isset($red["Kolicina"]) ? $red["Kolicina"] : 0,
            isset($red["Cena"]) ? $red["Cena"] : 0,
            isset($red["IDStavke"]) ? $red["IDStavke"] : null,
            isset($red["IDNabavke"]) ? $red["IDNabavke"] : null
        );
    }
}

?>

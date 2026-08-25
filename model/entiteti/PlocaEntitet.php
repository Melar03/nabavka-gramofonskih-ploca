<?php

class PlocaEntitet
{
    public $KataloskiBroj;
    public $NazivAlbuma;
    public $Izvodjac;
    public $OznakaZanra;
    public $NazivFajlaSlike;
    public $Izdavac;
    public $GodinaIzdanja;

    public function __construct($KataloskiBroj = "", $NazivAlbuma = "", $Izvodjac = "", $OznakaZanra = "", $NazivFajlaSlike = "", $Izdavac = "", $GodinaIzdanja = "")
    {
        $this->KataloskiBroj = $KataloskiBroj;
        $this->NazivAlbuma = $NazivAlbuma;
        $this->Izvodjac = $Izvodjac;
        $this->OznakaZanra = $OznakaZanra;
        $this->NazivFajlaSlike = $NazivFajlaSlike;
        $this->Izdavac = $Izdavac;
        $this->GodinaIzdanja = $GodinaIzdanja;
    }

    public static function IzRedaBaze($red)
    {
        return new PlocaEntitet(
            isset($red["KataloskiBroj"]) ? $red["KataloskiBroj"] : "",
            isset($red["NazivAlbuma"]) ? $red["NazivAlbuma"] : "",
            isset($red["Izvodjac"]) ? $red["Izvodjac"] : "",
            isset($red["OznakaZanra"]) ? $red["OznakaZanra"] : "",
            isset($red["NazivFajlaSlike"]) ? $red["NazivFajlaSlike"] : "",
            isset($red["Izdavac"]) ? $red["Izdavac"] : "",
            isset($red["GodinaIzdanja"]) ? $red["GodinaIzdanja"] : ""
        );
    }
}

?>

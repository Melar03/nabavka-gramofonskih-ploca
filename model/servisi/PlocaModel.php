<?php

class PlocaModel
{
    private $konekcija;
    private $baza;

    public function __construct($konekcija, $baza)
    {
        $this->konekcija = $konekcija;
        $this->baza = $baza;
    }

    public function DajSvePloceZaNabavku()
    {
        $upit = "SELECT `KataloskiBroj`, `NazivAlbuma`, `Cena`
                 FROM `".$this->baza."`.`gramofonska_ploca`
                 ORDER BY `NazivAlbuma` ASC";

        return mysqli_query($this->konekcija, $upit);
    }
}

?>

<?php

require_once __DIR__ . "/../model/entiteti/PlocaEntitet.php";

class DBPloca extends Tabela
{
    public $KataloskiBroj;
    public $NazivAlbuma;
    public $Izvodjac;
    public $OznakaZanra;
    public $NazivFajlaSlike;
    public $Izdavac;
    public $GodinaIzdanja;

    public function DajKolekcijuSvihPloca()
    {
        $SQL = "SELECT * FROM `gramofonska_ploca` ORDER BY NazivAlbuma ASC";
        $this->UcitajSvePoUpitu($SQL);
        return $this->Kolekcija;
    }

    public function UcitajPlocuPoKataloskomBroju($KataloskiBrojParametar)
    {
        $SQL = "SELECT * FROM `gramofonska_ploca` WHERE `KataloskiBroj`='".$KataloskiBrojParametar."'";
        $this->UcitajSvePoUpitu($SQL);
    }

    public function DajOznakuZanraPloce($KataloskiBrojParametar)
    {
        $SQL = "SELECT `OznakaZanra` FROM `gramofonska_ploca` WHERE `KataloskiBroj`='".$KataloskiBrojParametar."'";
        $this->UcitajSvePoUpitu($SQL);
        return $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 0);
    }

    public function DodajNovuPlocu()
    {
        $SQL = "INSERT INTO `gramofonska_ploca`
        (`KataloskiBroj`, `NazivAlbuma`, `Izvodjac`, `OznakaZanra`, `NazivFajlaSlike`, `Izdavac`, `GodinaIzdanja`)
        VALUES
        ('$this->KataloskiBroj', '$this->NazivAlbuma', '$this->Izvodjac', '$this->OznakaZanra', '$this->NazivFajlaSlike', '$this->Izdavac', '$this->GodinaIzdanja')";

        $greska = $this->IzvrsiAktivanSQLUpit($SQL);
        return $greska;
    }

    public function ObrisiPlocu($IdZaBrisanje)
    {
        $SQL = "DELETE FROM `gramofonska_ploca` WHERE `KataloskiBroj`='".$IdZaBrisanje."'";
        $greska = $this->IzvrsiAktivanSQLUpit($SQL);
        return $greska;
    }

    public function IzmeniPlocu($StariKataloskiBroj, $KataloskiBroj, $NazivAlbuma, $Izvodjac, $OznakaZanra, $NazivFajlaSlike, $Izdavac, $GodinaIzdanja)
    {
        $SQL = "UPDATE `gramofonska_ploca`
        SET `KataloskiBroj`='".$KataloskiBroj."',
            `NazivAlbuma`='".$NazivAlbuma."',
            `Izvodjac`='".$Izvodjac."',
            `OznakaZanra`='".$OznakaZanra."',
            `NazivFajlaSlike`='".$NazivFajlaSlike."',
            `Izdavac`='".$Izdavac."',
            `GodinaIzdanja`='".$GodinaIzdanja."'
        WHERE `KataloskiBroj`='".$StariKataloskiBroj."'";

        $greska = $this->IzvrsiAktivanSQLUpit($SQL);
        return $greska;
    }

    public function DajSvePloceKaoModele()
    {
        $SQL = "SELECT * FROM `".$this->NazivBazePodataka."`.`gramofonska_ploca` ORDER BY NazivAlbuma ASC";

        $this->UcitajSvePoUpitu($SQL);

        $ploce = array();

        for ($i = 0; $i < $this->BrojZapisa; $i++) {
            $red = array(
                "KataloskiBroj" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 0),
                "NazivAlbuma" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 1),
                "Izvodjac" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 2),
                "OznakaZanra" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 3),
                "NazivFajlaSlike" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 4),
                "Izdavac" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 6),
                "GodinaIzdanja" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 7)
            );

            $ploce[] = $this->NapraviPlocaEntitetIzReda($red);
        }

        return $ploce;
    }

    private function NapraviPlocaEntitetIzReda($red)
    {
        $ploca = new PlocaEntitet();
        $ploca->KataloskiBroj = isset($red["KataloskiBroj"]) ? $red["KataloskiBroj"] : "";
        $ploca->NazivAlbuma = isset($red["NazivAlbuma"]) ? $red["NazivAlbuma"] : "";
        $ploca->Izvodjac = isset($red["Izvodjac"]) ? $red["Izvodjac"] : "";
        $ploca->OznakaZanra = isset($red["OznakaZanra"]) ? $red["OznakaZanra"] : "";
        $ploca->NazivFajlaSlike = isset($red["NazivFajlaSlike"]) ? $red["NazivFajlaSlike"] : "";
        $ploca->Izdavac = isset($red["Izdavac"]) ? $red["Izdavac"] : "";
        $ploca->GodinaIzdanja = isset($red["GodinaIzdanja"]) ? $red["GodinaIzdanja"] : "";

        return $ploca;
    }

    public function DajSvePloceZaNabavku()
    {
        $SQL = "SELECT `KataloskiBroj`, `NazivAlbuma`, `Cena`
                FROM `gramofonska_ploca`
                ORDER BY `NazivAlbuma` ASC";

        $this->UcitajSvePoUpitu($SQL);

        return $this->Kolekcija;
    }
}

?>

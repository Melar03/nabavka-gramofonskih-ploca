<?php

class DBZanr extends Tabela
{
    public $Oznaka;
    public $Naziv;
    public $UkupanBrojPloca;

    public function UcitajKolekcijuSvihZanrova()
    {
        $SQL = "SELECT * FROM `".$this->NazivBazePodataka."`.`muzicki_zanr` ORDER BY Naziv ASC";
        $this->UcitajSvePoUpitu($SQL);
    }

    public function InkrementirajBrojPloca($OznakaZanra)
    {
        $KriterijumFiltriranja = "Oznaka='".$OznakaZanra."'";
        $StaraVrednost = $this->DajVrednostJednogPoljaPrvogZapisa(
            'UkupanBrojPloca',
            $KriterijumFiltriranja,
            'UkupanBrojPloca'
        );

        $NovaVrednost = $StaraVrednost + 1;

        $SQL = "UPDATE `".$this->NazivBazePodataka."`.`muzicki_zanr`
                SET UkupanBrojPloca=".$NovaVrednost."
                WHERE Oznaka='".$OznakaZanra."'";

        $greska = $this->IzvrsiAktivanSQLUpit($SQL);

        return $greska;
    }

    public function DekrementirajBrojPloca($OznakaZanra)
    {
        $KriterijumFiltriranja = "Oznaka='".$OznakaZanra."'";
        $StaraVrednost = $this->DajVrednostJednogPoljaPrvogZapisa(
            'UkupanBrojPloca',
            $KriterijumFiltriranja,
            'UkupanBrojPloca'
        );

        $NovaVrednost = $StaraVrednost - 1;

        $SQL = "UPDATE `".$this->NazivBazePodataka."`.`muzicki_zanr`
                SET UkupanBrojPloca=".$NovaVrednost."
                WHERE Oznaka='".$OznakaZanra."'";

        $greska = $this->IzvrsiAktivanSQLUpit($SQL);

        return $greska;
    }
}

?>

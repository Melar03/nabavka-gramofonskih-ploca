<?php

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . "/../../repozitorijumi/DBNabavka.php";
require_once __DIR__ . "/../../repozitorijumi/DBStavkaNabavke.php";
require_once __DIR__ . "/../../repozitorijumi/DBPloca.php";

class NabavkeController
{
    private $KonekcijaObject;
    private $DBNabavka;
    private $DBStavkaNabavke;
    private $DBPloca;

    public function __construct()
    {
        $this->KonekcijaObject = new Konekcija(__DIR__ . '/../../tehnoloskeKlase/BaznaParametriKonekcije.xml');
        $this->KonekcijaObject->connect();

        $this->DBNabavka = new DBNabavka($this->KonekcijaObject, "nabavka");
        $this->DBStavkaNabavke = new DBStavkaNabavke($this->KonekcijaObject, "stavka_nabavke");
        $this->DBPloca = new DBPloca($this->KonekcijaObject, "gramofonska_ploca");
    }

    public function DajSveNabavke($filterDobavljac = null, $filterDatum = null)
    {
        return $this->DBNabavka->DajSveNabavke($filterDobavljac, $filterDatum);
    }

    public function DajNabavkuPoID($IDNabavke)
    {
        return $this->DBNabavka->DajNabavkuPoID($IDNabavke);
    }

    public function DajNabavkuKaoModel($IDNabavke)
    {
        return $this->DBNabavka->DajNabavkuKaoModel($IDNabavke);
    }

    public function DajStavkeNabavke($IDNabavke)
    {
        return $this->DBStavkaNabavke->DajStavkeNabavke($IDNabavke);
    }

    public function DajUkupnuVrednostNabavke($IDNabavke)
    {
        return $this->DBStavkaNabavke->DajUkupnuVrednostNabavke($IDNabavke);
    }

    public function DajPloceZaNabavku()
    {
        return $this->DBPloca->DajSvePloceZaNabavku();
    }

    public function DajDozvoljeneDobavljace()
    {
        return array(
            "Disksont",
            "Jazz Records Beograd",
            "Vinilica",
            "Gramofon Beograd",
            "Big Bang Music Store"
        );
    }

    public function ZatvoriKonekciju()
    {
        $this->KonekcijaObject->disconnect();
    }
}

?>

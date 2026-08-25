<?php

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . "/../../model/servisi/NabavkaModel.php";
require_once __DIR__ . "/../../model/servisi/PlocaModel.php";
require_once __DIR__ . "/../../repozitorijumi/DBNabavka.php";

class NabavkeController
{
    private $KonekcijaObject;
    private $konekcija;
    private $baza;
    private $NabavkaModel;
    private $PlocaModel;
    private $DBNabavka;

    public function __construct()
    {
        $this->KonekcijaObject = new Konekcija(__DIR__ . '/../../tehnoloskeKlase/BaznaParametriKonekcije.xml');
        $this->KonekcijaObject->connect();

        $this->konekcija = $this->KonekcijaObject->konekcijaDB;
        $this->baza = $this->KonekcijaObject->KompletanNazivBazePodataka;

        $this->NabavkaModel = new NabavkaModel($this->konekcija, $this->baza);
        $this->PlocaModel = new PlocaModel($this->konekcija, $this->baza);
        $this->DBNabavka = new DBNabavka($this->KonekcijaObject, "nabavka");
    }

    public function DajSveNabavke($filterDobavljac = null, $filterDatum = null)
    {
        return $this->NabavkaModel->DajSveNabavke($filterDobavljac, $filterDatum);
    }

    public function DajNabavkuPoID($IDNabavke)
    {
        return $this->NabavkaModel->DajNabavkuPoID($IDNabavke);
    }

    public function DajNabavkuKaoModel($IDNabavke)
    {
        return $this->DBNabavka->DajNabavkuKaoModel($IDNabavke);
    }

    public function DajStavkeNabavke($IDNabavke)
    {
        return $this->NabavkaModel->DajStavkeNabavke($IDNabavke);
    }

    public function DajUkupnuVrednostNabavke($IDNabavke)
    {
        return $this->NabavkaModel->DajUkupnuVrednostNabavke($IDNabavke);
    }

    public function DajPloceZaNabavku()
    {
        return $this->PlocaModel->DajSvePloceZaNabavku();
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

    public function DajNabavkaModel()
    {
        return $this->NabavkaModel;
    }

    public function ZatvoriKonekciju()
    {
        $this->KonekcijaObject->disconnect();
    }
}

?>

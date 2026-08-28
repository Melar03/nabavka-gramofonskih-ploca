<?php

require_once __DIR__ . "/../model/entiteti/NabavkaEntitet.php";
require_once __DIR__ . "/DBStavkaNabavke.php";

class DBNabavka extends Tabela
{
    public function DodajNabavku($DatumNabavke, $Dobavljac, $Napomena)
    {
        $SQL = "INSERT INTO `nabavka`
                (DatumNabavke, Dobavljac, Napomena)
                VALUES
                ('".$DatumNabavke."', '".$Dobavljac."', '".$Napomena."')";

        return $this->IzvrsiAktivanSQLUpit($SQL);
    }

    public function DajPoslednjiID()
    {
        $SQL = "SELECT LAST_INSERT_ID()";

        $this->UcitajSvePoUpitu($SQL);

        return $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 0);
    }

    public function NabavkaPostoji($IDNabavke)
    {
        $SQL = "SELECT IDNabavke FROM `nabavka` WHERE IDNabavke = '".$IDNabavke."' LIMIT 1";
        $this->UcitajSvePoUpitu($SQL);
        return $this->BrojZapisa > 0;
    }

    public function IzmeniNabavku($IDNabavke, $DatumNabavke, $Dobavljac, $Napomena)
    {
        $SQL = "UPDATE `nabavka`
                SET DatumNabavke = '".$DatumNabavke."',
                    Dobavljac = '".$Dobavljac."',
                    Napomena = '".$Napomena."'
                WHERE IDNabavke = '".$IDNabavke."'";

        return $this->IzvrsiAktivanSQLUpit($SQL);
    }

    public function ObrisiNabavku($IDNabavke)
    {
        $SQL = "DELETE FROM `nabavka` WHERE IDNabavke = '".$IDNabavke."'";
        return $this->IzvrsiAktivanSQLUpit($SQL);
    }

    public function DajNabavkuKaoModel($IDNabavke)
    {
        $SQL = "SELECT IDNabavke, DatumNabavke, Dobavljac, Napomena
                FROM `nabavka`
                WHERE IDNabavke = '".$IDNabavke."'";

        $this->UcitajSvePoUpitu($SQL);

        if ($this->BrojZapisa == 0) {
            return null;
        }

        $red = array(
            "IDNabavke" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 0),
            "DatumNabavke" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 1),
            "Dobavljac" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 2),
            "Napomena" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 3)
        );

        $nabavka = new NabavkaEntitet();
        $nabavka->IDNabavke = $red["IDNabavke"];
        $nabavka->DatumNabavke = $red["DatumNabavke"];
        $nabavka->Dobavljac = $red["Dobavljac"];
        $nabavka->Napomena = $red["Napomena"];
        $nabavka->ListaStavki = array();

        $StavkaRepo = new DBStavkaNabavke($this->OtvorenaKonekcija, "stavka_nabavke");
        $stavke = $StavkaRepo->DajStavkeKaoModele($IDNabavke);

        foreach ($stavke as $stavka) {
            $nabavka->ListaStavki[] = $stavka;
        }

        return $nabavka;
    }

    public function DajSveNabavke($filterDobavljac = null, $filterDatum = null)
    {
        $konekcija = $this->OtvorenaKonekcija->konekcijaDB;

        $SQL = "
        SELECT
            n.IDNabavke,
            n.DatumNabavke,
            n.Dobavljac,
            n.Napomena,
            COALESCE(SUM(s.Kolicina * s.Cena), 0) AS UkupnaVrednost
        FROM `nabavka` n
        LEFT JOIN `stavka_nabavke` s ON n.IDNabavke = s.IDNabavke
        WHERE 1=1";

        if ($filterDobavljac != null && $filterDobavljac !== "") {
            $filterDobavljac = mysqli_real_escape_string($konekcija, $filterDobavljac);
            $SQL .= " AND n.Dobavljac = '".$filterDobavljac."'";
        }

        if ($filterDatum != null && $filterDatum !== "") {
            $filterDatum = mysqli_real_escape_string($konekcija, $filterDatum);
            $SQL .= " AND n.DatumNabavke = '".$filterDatum."'";
        }

        $SQL .= "
        GROUP BY n.IDNabavke, n.DatumNabavke, n.Dobavljac, n.Napomena
        ORDER BY n.DatumNabavke DESC, n.IDNabavke DESC";

        $this->UcitajSvePoUpitu($SQL);

        return $this->Kolekcija;
    }

    public function DajNabavkuPoID($IDNabavke)
    {
        $konekcija = $this->OtvorenaKonekcija->konekcijaDB;
        $IDNabavke = mysqli_real_escape_string($konekcija, $IDNabavke);

        $SQL = "SELECT * FROM `nabavka` WHERE IDNabavke = '".$IDNabavke."' LIMIT 1";
        $this->UcitajSvePoUpitu($SQL);

        if ($this->BrojZapisa == 0) {
            return null;
        }

        return mysqli_fetch_assoc($this->Kolekcija);
    }
}

?>
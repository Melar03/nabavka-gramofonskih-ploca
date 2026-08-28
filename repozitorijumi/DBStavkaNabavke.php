<?php

require_once __DIR__ . "/../model/entiteti/StavkaNabavkeEntitet.php";

class DBStavkaNabavke extends Tabela
{
    public function DodajStavkuNabavke($IDNabavke, $KataloskiBroj, $Kolicina, $Cena)
    {
        $SQL = "INSERT INTO `stavka_nabavke`
                (`IDNabavke`, `KataloskiBroj`, `Kolicina`, `Cena`)
                VALUES
                ('".$IDNabavke."', '".$KataloskiBroj."', '".$Kolicina."', '".$Cena."')";

        return $this->IzvrsiAktivanSQLUpit($SQL);
    }

    public function ObrisiStavkePoNabavci($IDNabavke)
    {
        $SQL = "DELETE FROM `stavka_nabavke` WHERE IDNabavke = '".$IDNabavke."'";
        return $this->IzvrsiAktivanSQLUpit($SQL);
    }

    public function DajStavkeKaoModele($IDNabavke)
    {
        $SQL = "SELECT 
                    s.IDStavke,
                    s.IDNabavke,
                    s.KataloskiBroj,
                    s.Kolicina,
                    s.Cena,
                    p.NazivAlbuma,
                    p.Izvodjac,
                    p.OznakaZanra,
                    p.NazivFajlaSlike,
                    p.Izdavac,
                    p.GodinaIzdanja
                FROM `stavka_nabavke` s
                INNER JOIN `gramofonska_ploca` p ON s.KataloskiBroj = p.KataloskiBroj
                WHERE s.IDNabavke = '".$IDNabavke."'";

        $this->UcitajSvePoUpitu($SQL);

        $stavke = array();

        for ($i = 0; $i < $this->BrojZapisa; $i++) {
            $red = array(
                "IDStavke" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 0),
                "IDNabavke" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 1),
                "KataloskiBroj" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 2),
                "Kolicina" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 3),
                "Cena" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 4),
                "NazivAlbuma" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 5),
                "Izvodjac" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 6),
                "OznakaZanra" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 7),
                "NazivFajlaSlike" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 8),
                "Izdavac" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 9),
                "GodinaIzdanja" => $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, $i, 10)
            );

            $stavke[] = $this->NapraviStavkaEntitetIzReda($red);
        }

        return $stavke;
    }

    private function NapraviStavkaEntitetIzReda($red)
    {
        $ploca = new PlocaEntitet();
        $ploca->KataloskiBroj = isset($red["KataloskiBroj"]) ? $red["KataloskiBroj"] : "";
        $ploca->NazivAlbuma = isset($red["NazivAlbuma"]) ? $red["NazivAlbuma"] : "";
        $ploca->Izvodjac = isset($red["Izvodjac"]) ? $red["Izvodjac"] : "";
        $ploca->OznakaZanra = isset($red["OznakaZanra"]) ? $red["OznakaZanra"] : "";
        $ploca->NazivFajlaSlike = isset($red["NazivFajlaSlike"]) ? $red["NazivFajlaSlike"] : "";
        $ploca->Izdavac = isset($red["Izdavac"]) ? $red["Izdavac"] : "";
        $ploca->GodinaIzdanja = isset($red["GodinaIzdanja"]) ? $red["GodinaIzdanja"] : "";

        $stavka = new StavkaNabavkeEntitet();
        $stavka->IDStavke = isset($red["IDStavke"]) ? $red["IDStavke"] : null;
        $stavka->IDNabavke = isset($red["IDNabavke"]) ? $red["IDNabavke"] : null;
        $stavka->Ploca = $ploca;
        $stavka->Kolicina = isset($red["Kolicina"]) ? $red["Kolicina"] : 0;
        $stavka->Cena = isset($red["Cena"]) ? $red["Cena"] : 0;

        return $stavka;
    }

    public function DajStavkeNabavke($IDNabavke)
    {
        $konekcija = $this->OtvorenaKonekcija->konekcijaDB;
        $IDNabavke = mysqli_real_escape_string($konekcija, $IDNabavke);

        $SQL = "
        SELECT
            stavka_nabavke.IDStavke,
            stavka_nabavke.KataloskiBroj,
            gramofonska_ploca.NazivAlbuma,
            gramofonska_ploca.Izvodjac,
            gramofonska_ploca.Izdavac,
            gramofonska_ploca.GodinaIzdanja,
            stavka_nabavke.Kolicina,
            stavka_nabavke.Cena,
            (stavka_nabavke.Kolicina * stavka_nabavke.Cena) AS Ukupno
        FROM `stavka_nabavke`
        INNER JOIN `gramofonska_ploca`
        ON stavka_nabavke.KataloskiBroj = gramofonska_ploca.KataloskiBroj
        WHERE stavka_nabavke.IDNabavke = '".$IDNabavke."'
        ORDER BY stavka_nabavke.IDStavke";

        $this->UcitajSvePoUpitu($SQL);

        return $this->Kolekcija;
    }

    public function DajUkupnuVrednostNabavke($IDNabavke)
    {
        $konekcija = $this->OtvorenaKonekcija->konekcijaDB;
        $IDNabavke = mysqli_real_escape_string($konekcija, $IDNabavke);

        $SQL = "
        SELECT COALESCE(SUM(Kolicina * Cena), 0) AS Ukupno
        FROM `stavka_nabavke`
        WHERE IDNabavke = '".$IDNabavke."'";

        $this->UcitajSvePoUpitu($SQL);

        if ($this->BrojZapisa == 0) {
            return 0;
        }

        return $this->DajVrednostPoRednomBrojuZapisaPoRBPolja($this->Kolekcija, 0, 0);
    }
}

?>

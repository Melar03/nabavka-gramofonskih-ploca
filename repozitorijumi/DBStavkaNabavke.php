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

            $stavke[] = StavkaNabavkeEntitet::IzRedaBaze($red);
        }

        return $stavke;
    }
}

?>

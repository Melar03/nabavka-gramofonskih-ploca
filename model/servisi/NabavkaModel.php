<?php

class NabavkaModel
{
    private $konekcija;
    private $baza;

    public function __construct($konekcija, $baza)
    {
        $this->konekcija = $konekcija;
        $this->baza = $baza;
    }

    public function DajSveNabavke($filterDobavljac = null, $filterDatum = null)
    {
        $upit = "
        SELECT 
            n.IDNabavke,
            n.DatumNabavke,
            n.Dobavljac,
            n.Napomena,
            COALESCE(SUM(s.Kolicina * s.Cena), 0) AS UkupnaVrednost
        FROM `".$this->baza."`.`nabavka` n
        LEFT JOIN `".$this->baza."`.`stavka_nabavke` s ON n.IDNabavke = s.IDNabavke
        WHERE 1=1";

        if ($filterDobavljac != null && $filterDobavljac !== "") {
            $filterDobavljac = mysqli_real_escape_string($this->konekcija, $filterDobavljac);
            $upit .= " AND n.Dobavljac = '".$filterDobavljac."'";
        }

        if ($filterDatum != null && $filterDatum !== "") {
            $filterDatum = mysqli_real_escape_string($this->konekcija, $filterDatum);
            $upit .= " AND n.DatumNabavke = '".$filterDatum."'";
        }

        $upit .= "
        GROUP BY n.IDNabavke, n.DatumNabavke, n.Dobavljac, n.Napomena
        ORDER BY n.DatumNabavke DESC, n.IDNabavke DESC";

        return mysqli_query($this->konekcija, $upit);
    }

    public function DajNabavkuPoID($IDNabavke)
    {
        $IDNabavke = mysqli_real_escape_string($this->konekcija, $IDNabavke);

        $upit = "SELECT * FROM `".$this->baza."`.`nabavka` WHERE IDNabavke = '".$IDNabavke."' LIMIT 1";
        $rezultat = mysqli_query($this->konekcija, $upit);

        if ($rezultat && mysqli_num_rows($rezultat) > 0) {
            return mysqli_fetch_assoc($rezultat);
        }

        return null;
    }

    public function DajStavkeNabavke($IDNabavke)
    {
        $IDNabavke = mysqli_real_escape_string($this->konekcija, $IDNabavke);

        $upit = "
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
        FROM `".$this->baza."`.`stavka_nabavke`
        INNER JOIN `".$this->baza."`.`gramofonska_ploca`
        ON stavka_nabavke.KataloskiBroj = gramofonska_ploca.KataloskiBroj
        WHERE stavka_nabavke.IDNabavke = '".$IDNabavke."'
        ORDER BY stavka_nabavke.IDStavke";

        return mysqli_query($this->konekcija, $upit);
    }

    public function DajUkupnuVrednostNabavke($IDNabavke)
    {
        $IDNabavke = mysqli_real_escape_string($this->konekcija, $IDNabavke);

        $upit = "
        SELECT COALESCE(SUM(Kolicina * Cena), 0) AS Ukupno
        FROM `".$this->baza."`.`stavka_nabavke`
        WHERE IDNabavke = '".$IDNabavke."'";

        $rezultat = mysqli_query($this->konekcija, $upit);

        if ($rezultat && $red = mysqli_fetch_assoc($rezultat)) {
            return $red['Ukupno'];
        }

        return 0;
    }
}

?>

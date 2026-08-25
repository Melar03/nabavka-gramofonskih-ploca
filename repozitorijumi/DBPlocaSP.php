<?php

class DBPlocaSP extends Tabela
{
    public $KataloskiBroj;
    public $NazivAlbuma;
    public $Izvodjac;
    public $OznakaZanra;
    public $NazivFajlaSlike;
    public $Izdavac;
    public $GodinaIzdanja;

    public function DodajNovuPlocu()
    {
        $GreskarezultatPar1 = $this->IzvrsiAktivanSQLUpit("SET @KataloskiBrojParametar='".$this->KataloskiBroj."'");
        $GreskarezultatPar2 = $this->IzvrsiAktivanSQLUpit("SET @NazivAlbumaParametar='".$this->NazivAlbuma."'");
        $GreskarezultatPar3 = $this->IzvrsiAktivanSQLUpit("SET @IzvodjacParametar='".$this->Izvodjac."'");
        $GreskarezultatPar4 = $this->IzvrsiAktivanSQLUpit("SET @OznakaZanraParametar='".$this->OznakaZanra."'");
        $GreskarezultatPar5 = $this->IzvrsiAktivanSQLUpit("SET @NazivFajlaSlikeParametar='".$this->NazivFajlaSlike."'");
        $GreskarezultatPar6 = $this->IzvrsiAktivanSQLUpit("SET @IzdavacParametar='".$this->Izdavac."'");
        $GreskarezultatPar7 = $this->IzvrsiAktivanSQLUpit("SET @GodinaIzdanjaParametar='".$this->GodinaIzdanja."'");

        $GreskarezultatCall = $this->IzvrsiAktivanSQLUpit(
            "CALL `DodajPlocu`(@KataloskiBrojParametar, @NazivAlbumaParametar, @IzvodjacParametar, @OznakaZanraParametar, @NazivFajlaSlikeParametar, @IzdavacParametar, @GodinaIzdanjaParametar);"
        );

        $greska = $GreskarezultatPar1.$GreskarezultatPar2.$GreskarezultatPar3.$GreskarezultatPar4.$GreskarezultatPar5.$GreskarezultatPar6.$GreskarezultatPar7.$GreskarezultatCall;
        return $greska;
    }
}

?>

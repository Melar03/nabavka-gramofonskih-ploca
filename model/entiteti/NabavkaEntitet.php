<?php

require_once __DIR__ . "/StavkaNabavkeEntitet.php";

class NabavkaEntitet
{
    public $IDNabavke;
    public $DatumNabavke;
    public $Dobavljac;
    public $Napomena;
    /** @var StavkaNabavkeEntitet[] */
    public $ListaStavki = array();
}

?>

<?php
session_start();

$korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

if (!isset($korisnik)) {
    header('Location:../../ruter.php?stranica=prijava');
    exit();
}

$datumNabavke = isset($_POST['datumNabavke']) ? trim($_POST['datumNabavke']) : "";
$dobavljac = isset($_POST['dobavljac']) ? trim($_POST['dobavljac']) : "";
$napomena = isset($_POST['napomena']) ? trim($_POST['napomena']) : "";

$kataloskiBrojNiz = isset($_POST['kataloskiBroj']) ? $_POST['kataloskiBroj'] : array();
$kolicinaNiz = isset($_POST['kolicina']) ? $_POST['kolicina'] : array();
$cenaNiz = isset($_POST['cena']) ? $_POST['cena'] : array();

$povratakUrl = "../../ruter.php?stranica=novaNabavka";

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTransakcija.php';

require_once __DIR__ . '/../../model/entiteti/PlocaEntitet.php';
require_once __DIR__ . '/../../model/entiteti/StavkaNabavkeEntitet.php';
require_once __DIR__ . '/../../model/entiteti/NabavkaEntitet.php';

require_once __DIR__ . "/../../repozitorijumi/DBNabavka.php";
require_once __DIR__ . "/../../repozitorijumi/DBStavkaNabavke.php";
require_once __DIR__ . "/nabavkaValidacija.php";

nabavkaValidirajMaster($datumNabavke, $dobavljac, $napomena, $povratakUrl);

$KonekcijaObject = new Konekcija(__DIR__ . "/../../tehnoloskeKlase/BaznaParametriKonekcije.xml");
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    die("Није успостављена конекција ка бази података.");
}

$konekcija = $KonekcijaObject->konekcijaDB;
$baza = $KonekcijaObject->KompletanNazivBazePodataka;

$listaStavki = nabavkaValidirajStavke($kataloskiBrojNiz, $kolicinaNiz, $cenaNiz, $povratakUrl, $konekcija, $baza);

$NabavkaEntitet = new NabavkaEntitet();
$NabavkaEntitet->DatumNabavke = $datumNabavke;
$NabavkaEntitet->Dobavljac = $dobavljac;
$NabavkaEntitet->Napomena = $napomena;
$NabavkaEntitet->ListaStavki = $listaStavki;

$datumNabavke = mysqli_real_escape_string($konekcija, $datumNabavke);
$dobavljac = mysqli_real_escape_string($konekcija, $dobavljac);
$napomena = mysqli_real_escape_string($konekcija, $napomena);

$TransakcijaObject = new Transakcija($KonekcijaObject);
$TransakcijaObject->ZapocniTransakciju();

$NabavkaObject = new DBNabavka($KonekcijaObject, "nabavka");
$StavkaObject = new DBStavkaNabavke($KonekcijaObject, "stavka_nabavke");

$utvrdjenaGreska = "";

$utvrdjenaGreska .= $NabavkaObject->DodajNabavku($datumNabavke, $dobavljac, $napomena);
$idNabavke = $NabavkaObject->DajPoslednjiID();

if ($idNabavke == null || $idNabavke == "" || $idNabavke == 0) {
    $utvrdjenaGreska .= " Грешка: није креиран нови запис nabavke.";
}

foreach ($NabavkaEntitet->ListaStavki as $stavka) {
    $kataloskiBroj = mysqli_real_escape_string($konekcija, $stavka->Ploca->KataloskiBroj);
    $kolicina = mysqli_real_escape_string($konekcija, $stavka->Kolicina);
    $cena = mysqli_real_escape_string($konekcija, $stavka->Cena);

    $utvrdjenaGreska .= $StavkaObject->DodajStavkuNabavke($idNabavke, $kataloskiBroj, $kolicina, $cena);
}

$TransakcijaObject->ZavrsiTransakciju($utvrdjenaGreska);

if ($utvrdjenaGreska != "") {
    echo "Грешка приликом снимања набavke.";
    echo "<br>";
    echo $utvrdjenaGreska;
    echo "<br><br><a href='../../ruter.php?stranica=novaNabavka'>ПОВРАТАК</a>";
} else {
    header("Location:../../ruter.php?stranica=nabavkaDetalj&id=".$idNabavke);
    exit();
}

$KonekcijaObject->disconnect();
?>

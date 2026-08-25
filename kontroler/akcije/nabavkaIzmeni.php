<?php
session_start();

$korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

if (!isset($korisnik)) {
    header('Location:../../ruter.php?stranica=prijava');
    exit();
}

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTransakcija.php';

require_once __DIR__ . '/../../model/entiteti/PlocaEntitet.php';
require_once __DIR__ . '/../../model/entiteti/StavkaNabavkeEntitet.php';
require_once __DIR__ . '/../../model/entiteti/NabavkaEntitet.php';

require_once __DIR__ . "/../../repozitorijumi/DBNabavka.php";
require_once __DIR__ . "/../../repozitorijumi/DBStavkaNabavke.php";
require_once __DIR__ . "/nabavkaValidacija.php";

$idNabavke = isset($_POST['idNabavke']) ? trim($_POST['idNabavke']) : "";
$datumNabavke = isset($_POST['datumNabavke']) ? trim($_POST['datumNabavke']) : "";
$dobavljac = isset($_POST['dobavljac']) ? trim($_POST['dobavljac']) : "";
$napomena = isset($_POST['napomena']) ? trim($_POST['napomena']) : "";

$kataloskiBrojNiz = isset($_POST['kataloskiBroj']) ? $_POST['kataloskiBroj'] : array();
$kolicinaNiz = isset($_POST['kolicina']) ? $_POST['kolicina'] : array();
$cenaNiz = isset($_POST['cena']) ? $_POST['cena'] : array();

$povratakUrl = "../../ruter.php?stranica=nabavkaIzmenaForm";

if (!nabavkaProveriID($idNabavke)) {
    die("Грешка: Нису прослеђени исправни подаци о набавци.<br><br><a href='../../ruter.php?stranica=nabavke'>ПОВРАТАК</a>");
}

nabavkaValidirajMaster($datumNabavke, $dobavljac, $napomena, $povratakUrl);

$KonekcijaObject = new Konekcija(__DIR__ . "/../../tehnoloskeKlase/BaznaParametriKonekcije.xml");
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    die("Није успостављена конекција ка бази података.");
}

$konekcija = $KonekcijaObject->konekcijaDB;
$baza = $KonekcijaObject->KompletanNazivBazePodataka;

$listaStavki = nabavkaValidirajStavke($kataloskiBrojNiz, $kolicinaNiz, $cenaNiz, $povratakUrl, $konekcija, $baza);

$NabavkaObject = new DBNabavka($KonekcijaObject, "nabavka");

if (!$NabavkaObject->NabavkaPostoji($idNabavke)) {
    die("Грешка: Набавка не постоји.<br><br><a href='../../ruter.php?stranica=nabavke'>ПОВРАТАК</a>");
}

$datumNabavke = mysqli_real_escape_string($konekcija, $datumNabavke);
$dobavljac = mysqli_real_escape_string($konekcija, $dobavljac);
$napomena = mysqli_real_escape_string($konekcija, $napomena);
$idNabavke = mysqli_real_escape_string($konekcija, $idNabavke);

$TransakcijaObject = new Transakcija($KonekcijaObject);
$TransakcijaObject->ZapocniTransakciju();

$StavkaObject = new DBStavkaNabavke($KonekcijaObject, "stavka_nabavke");

$utvrdjenaGreska = "";
$utvrdjenaGreska .= $NabavkaObject->IzmeniNabavku($idNabavke, $datumNabavke, $dobavljac, $napomena);
$utvrdjenaGreska .= $StavkaObject->ObrisiStavkePoNabavci($idNabavke);

foreach ($listaStavki as $stavka) {
    $kataloskiBroj = mysqli_real_escape_string($konekcija, $stavka->Ploca->KataloskiBroj);
    $kolicina = mysqli_real_escape_string($konekcija, $stavka->Kolicina);
    $cena = mysqli_real_escape_string($konekcija, $stavka->Cena);

    $utvrdjenaGreska .= $StavkaObject->DodajStavkuNabavke($idNabavke, $kataloskiBroj, $kolicina, $cena);
}

$TransakcijaObject->ZavrsiTransakciju($utvrdjenaGreska);

if ($utvrdjenaGreska != "") {
    echo "Грешка приликом измене набавке.";
    echo "<br>";
    echo $utvrdjenaGreska;
    echo "<br><br><a href='../../ruter.php?stranica=nabavkaDetalj&id=".$idNabavke."'>ПОВРАТАК</a>";
} else {
    header("Location:../../ruter.php?stranica=nabavkaDetalj&id=".$idNabavke);
    exit();
}

$KonekcijaObject->disconnect();
?>

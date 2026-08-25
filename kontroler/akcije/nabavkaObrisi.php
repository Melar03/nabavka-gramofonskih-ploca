<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

if (!isset($korisnik)) {
    header('Location:ruter.php?stranica=prijava');
    exit();
}

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTransakcija.php';
require_once __DIR__ . "/../../repozitorijumi/DBNabavka.php";
require_once __DIR__ . "/nabavkaValidacija.php";

$idNabavke = isset($_POST['idNabavke']) ? trim($_POST['idNabavke']) : "";

if (!nabavkaProveriID($idNabavke)) {
    die("Грешка: Нису прослеђени исправни подаци о набавци.<br><br><a href='ruter.php?stranica=nabavke'>ПОВРАТАК</a>");
}

$KonekcijaObject = new Konekcija(__DIR__ . "/../../tehnoloskeKlase/BaznaParametriKonekcije.xml");
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    die("Није успостављена конекција ка бази података.");
}

$NabavkaObject = new DBNabavka($KonekcijaObject, "nabavka");

if (!$NabavkaObject->NabavkaPostoji($idNabavke)) {
    die("Грешка: Набавка не постоји.<br><br><a href='ruter.php?stranica=nabavke'>ПОВРАТАК</a>");
}

$TransakcijaObject = new Transakcija($KonekcijaObject);
$TransakcijaObject->ZapocniTransakciju();

$utvrdjenaGreska = $NabavkaObject->ObrisiNabavku($idNabavke);

$TransakcijaObject->ZavrsiTransakciju($utvrdjenaGreska);

if ($utvrdjenaGreska != "") {
    echo "Грешка приликом брисања набавке.";
    echo "<br>";
    echo $utvrdjenaGreska;
    echo "<br><br><a href='ruter.php?stranica=nabavke'>ПОВРАТАК</a>";
} else {
    header("Location:ruter.php?stranica=nabavke");
    exit();
}

$KonekcijaObject->disconnect();
?>

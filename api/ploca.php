<?php
header("Content-Type: application/json; charset=UTF-8");

require "../tehnoloskeKlase/BaznaKonekcija.php";

if (!isset($_GET['kataloskiBroj']) || $_GET['kataloskiBroj'] == "") {
    echo json_encode(["greska" => "Kataloški broj nije prosleđen"], JSON_UNESCAPED_UNICODE);
    exit();
}

$kataloskiBroj = $_GET['kataloskiBroj'];

$KonekcijaObject = new Konekcija('../tehnoloskeKlase/BaznaParametriKonekcije.xml');
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    echo json_encode(["greska" => "Nije uspela konekcija sa bazom"], JSON_UNESCAPED_UNICODE);
    exit();
}

$konekcija = $KonekcijaObject->konekcijaDB;
$baza = $KonekcijaObject->KompletanNazivBazePodataka;

$kataloskiBroj = mysqli_real_escape_string($konekcija, $kataloskiBroj);

$upit = "SELECT KataloskiBroj, NazivAlbuma, Izvodjac, Izdavac, GodinaIzdanja, OznakaZanra, NazivFajlaSlike
         FROM `$baza`.`gramofonska_ploca`
         WHERE KataloskiBroj = '$kataloskiBroj'";

$rezultat = mysqli_query($konekcija, $upit);

if (!$rezultat || mysqli_num_rows($rezultat) == 0) {
    echo json_encode(["poruka" => "Ploča nije pronađena"], JSON_UNESCAPED_UNICODE);
} else {
    $ploca = mysqli_fetch_assoc($rezultat);
    echo json_encode($ploca, JSON_UNESCAPED_UNICODE);
}

$KonekcijaObject->disconnect();
?>

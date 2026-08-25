<?php
header("Content-Type: application/json; charset=UTF-8");

require "../tehnoloskeKlase/BaznaKonekcija.php";

$KonekcijaObject = new Konekcija('../tehnoloskeKlase/BaznaParametriKonekcije.xml');
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    echo json_encode(["greska" => "Nije uspela konekcija sa bazom"], JSON_UNESCAPED_UNICODE);
    exit();
}

$konekcija = $KonekcijaObject->konekcijaDB;
$baza = $KonekcijaObject->KompletanNazivBazePodataka;

$upit = "SELECT KataloskiBroj, NazivAlbuma, Izvodjac, Izdavac, GodinaIzdanja, OznakaZanra, NazivFajlaSlike
         FROM `$baza`.`gramofonska_ploca`
         ORDER BY NazivAlbuma ASC";
$rezultat = mysqli_query($konekcija, $upit);

$ploce = [];

if ($rezultat) {
    while ($red = mysqli_fetch_assoc($rezultat)) {
        $ploce[] = $red;
    }
}

echo json_encode($ploce, JSON_UNESCAPED_UNICODE);

$KonekcijaObject->disconnect();
?>

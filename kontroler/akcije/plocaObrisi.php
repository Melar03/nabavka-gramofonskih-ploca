<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

if (!isset($korisnik)) {
    header('Location:ruter.php?stranica=prijava');
    exit();
}

$IdZaBrisanje = isset($_POST['kataloskiBroj']) ? $_POST['kataloskiBroj'] : "";

require __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require __DIR__ . '/../../tehnoloskeKlase/BaznaTransakcija.php';
require __DIR__ . '/../../repozitorijumi/DBPloca.php';
require __DIR__ . '/../../repozitorijumi/DBZanr.php';

$KonekcijaObject = new Konekcija(__DIR__ . '/../../tehnoloskeKlase/BaznaParametriKonekcije.xml');
$KonekcijaObject->connect();

$UtvrdjenaGreska = "";

if ($KonekcijaObject->konekcijaDB) {

    $konekcija = $KonekcijaObject->konekcijaDB;
    $baza = $KonekcijaObject->KompletanNazivBazePodataka;

    $IdZaBrisanje = mysqli_real_escape_string($konekcija, $IdZaBrisanje);

    $provera = mysqli_query(
        $konekcija,
        "SELECT COUNT(*) AS broj FROM `$baza`.`stavka_nabavke` WHERE KataloskiBroj='$IdZaBrisanje'"
    );

    $red = mysqli_fetch_assoc($provera);

    if ($red['broj'] > 0) {
        $KonekcijaObject->disconnect();

        die("Грешка: Плоча се не може обрисати јер постоји у евидентираним набавкама.<br><br><a href=\"ruter.php?stranica=ploce\">ПОВРАТАК</a>");
    }

    $TransakcijaObject = new Transakcija($KonekcijaObject);
    $TransakcijaObject->ZapocniTransakciju();

    $PlocaObject = new DBPloca($KonekcijaObject, 'gramofonska_ploca');

    $OznakaZanra = $PlocaObject->DajOznakuZanraPloce($IdZaBrisanje);
    $greska1 = $PlocaObject->ObrisiPlocu($IdZaBrisanje);

    $ZanrObject = new DBZanr($KonekcijaObject, 'muzicki_zanr');
    $greska2 = $ZanrObject->DekrementirajBrojPloca($OznakaZanra);

    $UtvrdjenaGreska = $greska1 . $greska2;

    $TransakcijaObject->ZavrsiTransakciju($UtvrdjenaGreska);
}

$KonekcijaObject->disconnect();

if ($UtvrdjenaGreska) {
    echo "Грешка: $UtvrdjenaGreska";
    echo "<br><br>";
    echo "<a href=\"ruter.php?stranica=ploce\">ПОВРАТАК</a>";
} else {
    header('Location:ruter.php?stranica=ploce');
    exit();
}
?>

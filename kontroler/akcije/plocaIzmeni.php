<?php
session_start();

$korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

if (!isset($korisnik)) {
    header('Location:../../ruter.php?stranica=prijava');
    exit();
}

$KataloskiBroj = isset($_POST['kataloskiBroj']) ? trim($_POST['kataloskiBroj']) : "";
$StariKataloskiBroj = isset($_POST['StariKataloskiBroj']) ? trim($_POST['StariKataloskiBroj']) : "";
$NazivAlbuma = isset($_POST['naziv']) ? trim($_POST['naziv']) : "";
$Izvodjac = isset($_POST['izvodjac']) ? trim($_POST['izvodjac']) : "";
$Izdavac = isset($_POST['izdavac']) ? trim($_POST['izdavac']) : "";
$GodinaIzdanja = isset($_POST['godinaIzdanja']) ? trim($_POST['godinaIzdanja']) : "";
$OznakaZanra = isset($_POST['oznakaZanra']) ? trim($_POST['oznakaZanra']) : "";
$StaraOznakaZanra = isset($_POST['StaraOznakaZanra']) ? trim($_POST['StaraOznakaZanra']) : "";
$StariNazivFajlaSlike = isset($_POST['StariNazivFajlaSlike']) ? trim($_POST['StariNazivFajlaSlike']) : "";

if ($KataloskiBroj == "" || $StariKataloskiBroj == "" || $NazivAlbuma == "" || $Izvodjac == "" || $Izdavac == "" || $GodinaIzdanja == "" || $OznakaZanra == "") {
    die("Грешка: Сва обавезна поља морају бити попуњена.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

if (strlen($KataloskiBroj) > 13) {
    die("Грешка: Каталошки број не сме бити дужи од 13 карактера.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

if (strlen($NazivAlbuma) > 100) {
    die("Грешка: Назив албума не сме бити дужи од 100 карактера.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

if (strlen($Izvodjac) > 100) {
    die("Грешка: Извођач не сме бити дужи од 100 карактера.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

if (strlen($Izdavac) > 100) {
    die("Грешка: Издавач не сме бити дужи од 100 карактера.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

$tekucaGodina = (int)date("Y");
if (!ctype_digit($GodinaIzdanja) || (int)$GodinaIzdanja < 1880 || (int)$GodinaIzdanja > $tekucaGodina) {
    die("Грешка: Година издања мора бити цео број између 1880 и ".$tekucaGodina.".<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

$dozvoljeniZanrovi = array("RK", "JA", "PO", "KL", "SO");

if (!in_array($OznakaZanra, $dozvoljeniZanrovi)) {
    die("Грешка: Изабрани жанр није у дозвољеном домену вредности.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
}

$NazivFajlaSlike = "";
$uploadDir = __DIR__ . '/../../SlikePloca/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES["nazivFajlaSlike"]) && $_FILES["nazivFajlaSlike"]["error"] == 0) {
    $name = basename($_FILES["nazivFajlaSlike"]["name"]);
    $tmp_name = $_FILES["nazivFajlaSlike"]["tmp_name"];
    $ekstenzija = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $dozvoljeneEkstenzije = array("jpg", "jpeg", "png");

    if (!in_array($ekstenzija, $dozvoljeneEkstenzije)) {
        die("Грешка: Дозвољене су само JPG, JPEG и PNG слике.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
    }

    if (!empty($name)) {
        move_uploaded_file($tmp_name, $uploadDir.$name);
        $NazivFajlaSlike = $name;
    }
}

if ($NazivFajlaSlike == "") {
    $NazivFajlaSlike = $StariNazivFajlaSlike;
}

require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . '/../../repozitorijumi/DBPloca.php';
require_once __DIR__ . '/../../repozitorijumi/DBZanr.php';

$KonekcijaObject = new Konekcija(__DIR__ . '/../../tehnoloskeKlase/BaznaParametriKonekcije.xml');
$KonekcijaObject->connect();

if (!$KonekcijaObject->konekcijaDB) {
    die("Није успостављена конекција ка бази података!");
}

$konekcija = $KonekcijaObject->konekcijaDB;
$baza = $KonekcijaObject->KompletanNazivBazePodataka;

$KataloskiBroj = mysqli_real_escape_string($konekcija, $KataloskiBroj);
$StariKataloskiBroj = mysqli_real_escape_string($konekcija, $StariKataloskiBroj);
$NazivAlbuma = mysqli_real_escape_string($konekcija, $NazivAlbuma);
$Izvodjac = mysqli_real_escape_string($konekcija, $Izvodjac);
$Izdavac = mysqli_real_escape_string($konekcija, $Izdavac);
$GodinaIzdanja = (int)$GodinaIzdanja;
$OznakaZanra = mysqli_real_escape_string($konekcija, $OznakaZanra);
$StaraOznakaZanra = mysqli_real_escape_string($konekcija, $StaraOznakaZanra);
$NazivFajlaSlike = mysqli_real_escape_string($konekcija, $NazivFajlaSlike);

if ($KataloskiBroj != $StariKataloskiBroj) {
    $provera = mysqli_query($konekcija, "SELECT KataloskiBroj FROM `$baza`.`gramofonska_ploca` WHERE KataloskiBroj='$KataloskiBroj'");

    if (mysqli_num_rows($provera) > 0) {
        die("Грешка: Плоча са тим каталошким бројем већ постоји.<br><br><a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>");
    }
}

$PlocaObject = new DBPloca($KonekcijaObject, 'gramofonska_ploca');

$greska = $PlocaObject->IzmeniPlocu(
    $StariKataloskiBroj,
    $KataloskiBroj,
    $NazivAlbuma,
    $Izvodjac,
    $OznakaZanra,
    $NazivFajlaSlike,
    $Izdavac,
    $GodinaIzdanja
);

if (empty($greska) && $StaraOznakaZanra != "" && $StaraOznakaZanra != $OznakaZanra) {
    $ZanrObject = new DBZanr($KonekcijaObject, 'muzicki_zanr');
    $greska .= $ZanrObject->DekrementirajBrojPloca($StaraOznakaZanra);
    $greska .= $ZanrObject->InkrementirajBrojPloca($OznakaZanra);
}

$KonekcijaObject->disconnect();

if (isset($greska) && !empty($greska)) {
    echo "ГРЕШКА:";
    echo "<br><br>";
    echo $greska;
    echo "<br><br>";
    echo "<a href=\"../../ruter.php?stranica=ploce\">ПОВРАТАК</a>";
} else {
    header('Location:../../ruter.php?stranica=ploce');
    exit();
}
?>

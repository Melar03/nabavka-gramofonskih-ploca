<?php

require_once __DIR__ . '/../../model/entiteti/PlocaEntitet.php';
require_once __DIR__ . '/../../model/entiteti/StavkaNabavkeEntitet.php';

function nabavkaProveriID($idNabavke)
{
    if ($idNabavke == "" || !ctype_digit((string)$idNabavke) || (int)$idNabavke <= 0) {
        return false;
    }
    return true;
}

function nabavkaDozvoljeniDobavljaci()
{
    return array(
        "Disksont",
        "Jazz Records Beograd",
        "Vinilica",
        "Gramofon Beograd",
        "Big Bang Music Store"
    );
}

function nabavkaValidirajMaster($datumNabavke, $dobavljac, $napomena, $povratakUrl)
{
    if ($datumNabavke == "" || $dobavljac == "") {
        die("Грешка: Сва обавезна поља о набавци морају бити попуњена.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }

    $datumProvera = DateTime::createFromFormat('Y-m-d', $datumNabavke);
    if (!$datumProvera || $datumProvera->format('Y-m-d') !== $datumNabavke) {
        die("Грешка: Датум набавке није исправан.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }

    if (!in_array($dobavljac, nabavkaDozvoljeniDobavljaci())) {
        die("Грешка: Изабрани добављач није у дозвољеном домену вредности.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }

    if (strlen($napomena) > 255) {
        die("Грешка: Напомена не сме бити дужа од 255 карактера.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }
}

function nabavkaPlocaPostojiUSifarniku($konekcija, $baza, $kataloskiBroj)
{
    $kataloskiBrojEsc = mysqli_real_escape_string($konekcija, $kataloskiBroj);
    $provera = mysqli_query(
        $konekcija,
        "SELECT KataloskiBroj FROM `".$baza."`.`gramofonska_ploca` WHERE KataloskiBroj='".$kataloskiBrojEsc."'"
    );

    return $provera && mysqli_num_rows($provera) > 0;
}

function nabavkaValidirajStavke($kataloskiBrojNiz, $kolicinaNiz, $cenaNiz, $povratakUrl, $konekcija, $baza)
{
    if (!is_array($kataloskiBrojNiz) || count($kataloskiBrojNiz) == 0) {
        die("Грешка: Набавка мора имати најмање једну ставку.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }

    if (count($kataloskiBrojNiz) != count($kolicinaNiz) || count($kataloskiBrojNiz) != count($cenaNiz)) {
        die("Грешка: Подаци о ставкама набавке нису исправно прослеђени.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
    }

    $provereniKataloskiBrojevi = array();
    $listaStavki = array();

    for ($i = 0; $i < count($kataloskiBrojNiz); $i++) {
        $kataloskiBroj = trim($kataloskiBrojNiz[$i]);
        $kolicina = trim($kolicinaNiz[$i]);
        $cena = trim($cenaNiz[$i]);

        if ($kataloskiBroj == "" || $kolicina == "" || $cena == "") {
            die("Грешка: Сва поља у ставкама набавке морају бити попуњена.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
        }

        if (in_array($kataloskiBroj, $provereniKataloskiBrojevi)) {
            die("Грешка: Иста плоча не може бити унета више пута у оквиру исте набавке.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
        }

        $provereniKataloskiBrojevi[] = $kataloskiBroj;

        if (!nabavkaPlocaPostojiUSifarniku($konekcija, $baza, $kataloskiBroj)) {
            die("Грешка: Изабрана плоча не постоји у шифарнику.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
        }

        if (!is_numeric($kolicina) || $kolicina <= 0 || $kolicina > 100) {
            die("Грешка: Количина мора бити број у опсегу од 1 до 100.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
        }

        if (!is_numeric($cena) || $cena <= 0 || $cena > 100000) {
            die("Грешка: Цена мора бити број у опсегу од 1 до 100000.<br><br><a href='".$povratakUrl."'>ПОВРАТАК</a>");
        }

        $PlocaEntitet = new PlocaEntitet();
        $PlocaEntitet->KataloskiBroj = $kataloskiBroj;

        $stavka = new StavkaNabavkeEntitet();
        $stavka->Ploca = $PlocaEntitet;
        $stavka->Kolicina = $kolicina;
        $stavka->Cena = $cena;
        $listaStavki[] = $stavka;
    }

    return $listaStavki;
}

?>

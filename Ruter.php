<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$stranica = isset($_GET['stranica']) ? $_GET['stranica'] : 'prijava';

function proveriSesiju()
{
    $korisnik = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : null;

    if (!isset($korisnik)) {
        header('Location:ruter.php?stranica=prijava');
        exit();
    }
}

switch ($stranica) {

    case 'index':
        if (isset($_SESSION["korisnik"])) {
            header('Location:ruter.php?stranica=welcome');
        } else {
            header('Location:ruter.php?stranica=prijava');
        }
        exit();

    case 'prijava':
        if (isset($_SESSION["korisnik"])) {
            header('Location:ruter.php?stranica=welcome');
            exit();
        }
        include 'pogledi/prijava.php';
        break;

    case 'welcome':
        proveriSesiju();
        include 'pogledi/Welcome.php';
        break;

    case 'ploce':
        proveriSesiju();

        require_once 'kontroler/stranice/PloceController.php';

        $PloceController = new PloceController();
        $filter = isset($_GET['filtriraj']) ? $_GET['filter'] : null;
        $PlocaViewObject = $PloceController->DajSvePloce($filter);

        include 'pogledi/PloceLista.php';

        $PloceController->ZatvoriKonekciju();
        break;

    case 'unos':
        proveriSesiju();

        require_once 'kontroler/stranice/PloceController.php';

        $PloceController = new PloceController();

        $ZanrObject = $PloceController->DajSveZanrove();
        $KolekcijaZapisa = $ZanrObject->Kolekcija;
        $UkupanBrojZapisa = $ZanrObject->BrojZapisa;

        include 'pogledi/unos.php';

        $PloceController->ZatvoriKonekciju();
        break;

    case 'unosSP':
        proveriSesiju();

        require_once 'kontroler/stranice/PloceController.php';

        $PloceController = new PloceController();

        $ZanrObject = $PloceController->DajSveZanrove();
        $KolekcijaZapisa = $ZanrObject->Kolekcija;
        $UkupanBrojZapisa = $ZanrObject->BrojZapisa;

        include 'pogledi/unosSP.php';

        $PloceController->ZatvoriKonekciju();
        break;

    case 'izmenaForm':
        proveriSesiju();

        $StariKataloskiBrojZaIzmenu = isset($_POST['kataloskiBroj']) ? $_POST['kataloskiBroj'] : null;

        require_once 'kontroler/stranice/PloceController.php';

        $PloceController = new PloceController();

        $ZanrObject = $PloceController->DajSveZanrove();
        $PlocaObject = $PloceController->DajPlocuPoKataloskomBroju($StariKataloskiBrojZaIzmenu);

        $KolekcijaZapisa = $ZanrObject->Kolekcija;
        $UkupanBrojZapisa = $ZanrObject->BrojZapisa;

        $KolekcijaZapisaPloce = $PlocaObject->Kolekcija;
        $UkupanBrojZapisaPloce = $PlocaObject->BrojZapisa;

        if ($UkupanBrojZapisaPloce > 0) {
            $row = 0;
            $StariKataloskiBroj = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 0);
            $StariNaziv = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 1);
            $StariIzvodjac = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 2);
            $StaraOznakaZanra = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 3);
            $StariNazivFajlaSlike = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 4);
            $StariIzdavac = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 6);
            $StaraGodinaIzdanja = $PlocaObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisaPloce, $row, 7);
        } else {
            $StariKataloskiBroj = "";
            $StariNaziv = "";
            $StariIzvodjac = "";
            $StaraOznakaZanra = "";
            $StariNazivFajlaSlike = "";
            $StariIzdavac = "";
            $StaraGodinaIzdanja = "";
        }

        include 'pogledi/PlocaIzmeniForm.php';

        $PloceController->ZatvoriKonekciju();
        break;

    case 'stampa':
        proveriSesiju();

        require_once 'kontroler/stranice/PloceController.php';

        $PloceController = new PloceController();
        $filter = isset($_GET['filtriraj']) ? $_GET['filter'] : null;
        $PlocaViewObject = $PloceController->DajSvePloce($filter);

        include 'pogledi/PloceStampa.php';

        $PloceController->ZatvoriKonekciju();
        break;

    case 'parametarskaStampa':
        proveriSesiju();
        include 'pogledi/NabavkeParametarskaStampa.php';
        break;

    case 'stampaJedneNabavke':
        proveriSesiju();

        require_once 'kontroler/stranice/NabavkeController.php';

        $NabavkeController = new NabavkeController();

        $IDNabavke = isset($_GET['id']) ? trim($_GET['id']) : "";
        if ($IDNabavke == "" && isset($_POST['idNabavke'])) {
            $IDNabavke = trim($_POST['idNabavke']);
        }

        $nabavka = null;
        $stavkeNabavke = array();
        $evidentirao = isset($_SESSION["korisnik"]) ? $_SESSION["korisnik"] : "";

        if ($IDNabavke != "" && ctype_digit($IDNabavke)) {
            $nabavka = $NabavkeController->DajNabavkuPoID($IDNabavke);
            if ($nabavka != null) {
                $rezultatStavke = $NabavkeController->DajStavkeNabavke($IDNabavke);
                if ($rezultatStavke) {
                    while ($stavka = mysqli_fetch_assoc($rezultatStavke)) {
                        $stavkeNabavke[] = $stavka;
                    }
                }
            }
        }

        include 'pogledi/NabavkaStampa.php';

        $NabavkeController->ZatvoriKonekciju();
        break;

    case 'novaNabavka':
        proveriSesiju();

        require_once 'kontroler/stranice/NabavkeController.php';

        $NabavkeController = new NabavkeController();
        $rezultatPloce = $NabavkeController->DajPloceZaNabavku();

        $optionsPloce = "<option value=\"\">изаберите плочу...</option>";

        while ($ploca = mysqli_fetch_assoc($rezultatPloce)) {
            $optionsPloce .= "<option value='".$ploca['KataloskiBroj']."' data-cena='".$ploca['Cena']."'>
                    ".$ploca['NazivAlbuma']." - ".$ploca['KataloskiBroj']."
                  </option>";
        }

        include 'pogledi/NovaNabavka.php';

        $NabavkeController->ZatvoriKonekciju();
        break;

    case 'nabavke':
        proveriSesiju();

        require_once 'kontroler/stranice/NabavkeController.php';

        $NabavkeController = new NabavkeController();

        $filterDobavljac = null;
        $filterDatum = null;

        if (isset($_GET['svi'])) {
            $filterDobavljac = null;
            $filterDatum = null;
        } elseif (isset($_GET['filtriraj'])) {
            $filterDobavljac = isset($_GET['dobavljac']) ? trim($_GET['dobavljac']) : null;
            $filterDatum = isset($_GET['datumNabavke']) ? trim($_GET['datumNabavke']) : null;

            if ($filterDobavljac === "") {
                $filterDobavljac = null;
            }
            if ($filterDatum === "") {
                $filterDatum = null;
            }
        }

        if ($filterDobavljac === null) {
            $filterDobavljac = "";
        }
        if ($filterDatum === null) {
            $filterDatum = "";
        }

        $dozvoljeniDobavljaci = $NabavkeController->DajDozvoljeneDobavljace();
        $rezultatNabavke = $NabavkeController->DajSveNabavke(
            $filterDobavljac !== "" ? $filterDobavljac : null,
            $filterDatum !== "" ? $filterDatum : null
        );

        include 'pogledi/NabavkeLista.php';

        $NabavkeController->ZatvoriKonekciju();
        break;

    case 'nabavkaDetalj':
        proveriSesiju();

        require_once 'kontroler/stranice/NabavkeController.php';

        $NabavkeController = new NabavkeController();
        $IDNabavke = isset($_GET['id']) ? trim($_GET['id']) : "";

        $nabavka = null;
        $rezultatStavke = null;

        if ($IDNabavke != "" && ctype_digit($IDNabavke)) {
            $nabavka = $NabavkeController->DajNabavkuPoID($IDNabavke);
            if ($nabavka != null) {
                $rezultatStavke = $NabavkeController->DajStavkeNabavke($IDNabavke);
            }
        }

        include 'pogledi/NabavkaDetalj.php';

        $NabavkeController->ZatvoriKonekciju();
        break;

    case 'nabavkaIzmenaForm':
        proveriSesiju();

        require_once 'kontroler/stranice/NabavkeController.php';

        $NabavkeController = new NabavkeController();
        $IDNabavke = isset($_POST['idNabavke']) ? trim($_POST['idNabavke']) : "";

        if ($IDNabavke == "" || !ctype_digit($IDNabavke)) {
            header('Location:ruter.php?stranica=nabavke');
            exit();
        }

        $NabavkaEntitet = $NabavkeController->DajNabavkuKaoModel($IDNabavke);

        if ($NabavkaEntitet == null) {
            header('Location:ruter.php?stranica=nabavke');
            exit();
        }

        $dozvoljeniDobavljaci = $NabavkeController->DajDozvoljeneDobavljace();
        $rezultatPloce = $NabavkeController->DajPloceZaNabavku();

        $ploceLista = array();
        $optionsPloce = "<option value=\"\">изаберите плочу...</option>";

        while ($ploca = mysqli_fetch_assoc($rezultatPloce)) {
            $ploceLista[] = $ploca;
            $optionsPloce .= "<option value='".$ploca['KataloskiBroj']."' data-cena='".$ploca['Cena']."'>
                    ".$ploca['NazivAlbuma']." - ".$ploca['KataloskiBroj']."
                  </option>";
        }

        include 'pogledi/NabavkaIzmeniForm.php';

        $NabavkeController->ZatvoriKonekciju();
        break;

    case 'obrisiNabavku':
        proveriSesiju();
        require_once 'kontroler/akcije/nabavkaObrisi.php';
        break;

    case 'obrisiPlocu':
        proveriSesiju();
        require_once 'kontroler/akcije/plocaObrisi.php';
        break;

    default:
        if (isset($_SESSION["korisnik"])) {
            header('Location:ruter.php?stranica=welcome');
        } else {
            header('Location:ruter.php?stranica=prijava');
        }
        exit();
}
?>

<?php
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaKonekcija.php';
require_once __DIR__ . '/../../tehnoloskeKlase/BaznaTabela.php';
require_once __DIR__ . '/../../repozitorijumi/DBZanr.php';
require_once __DIR__ . '/../../repozitorijumi/DBPloca.php';
require_once __DIR__ . '/../../repozitorijumi/DBPlocaV.php';

class PloceController
{
    private $KonekcijaObject;

    public function __construct()
    {
        $this->KonekcijaObject = new Konekcija(__DIR__ . '/../../tehnoloskeKlase/BaznaParametriKonekcije.xml');
        $this->KonekcijaObject->connect();
    }

    public function DajZanrove()
    {
        $zanrObject = new DBZanr($this->KonekcijaObject, 'muzicki_zanr');
        $zanrObject->UcitajKolekcijuSvihZanrova();

        return $zanrObject;
    }

    public function DajSveZanrove()
    {
        return $this->DajZanrove();
    }

    public function DajSvePloce($filter = null)
    {
        $plocaViewObject = new DBPlocaV($this->KonekcijaObject, 'svipodacioplocamasaslikom');
        $plocaViewObject->DajSvePodatkeOPlocama($filter);
        return $plocaViewObject;
    }

    public function DajPlocuPoKataloskomBroju($kataloskiBroj)
    {
        $plocaObject = new DBPloca($this->KonekcijaObject, 'gramofonska_ploca');
        $plocaObject->UcitajPlocuPoKataloskomBroju($kataloskiBroj);
        return $plocaObject;
    }

    public function DajPlocuZaIzmenu($kataloskiBroj)
    {
        return $this->DajPlocuPoKataloskomBroju($kataloskiBroj);
    }

    public function DajPlocuZaStampu($filter)
    {
        $plocaObject = new DBPlocaV(
            $this->KonekcijaObject,
            'svipodacioplocamasaslikom'
        );

        $plocaObject->DajSvePodatkeOPlocama($filter);

        return $plocaObject;
    }

    public function ZatvoriKonekciju()
    {
        $this->KonekcijaObject->disconnect();
    }
}
?>

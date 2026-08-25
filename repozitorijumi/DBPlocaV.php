<?php

class DBPlocaV extends Tabela
{
    public function DajSvePodatkeOPlocama($filterParametar)
    {
        if (isset($filterParametar) && $filterParametar != "")
        {
            $upit = "SELECT * FROM `".$this->NazivBazePodataka."`.`svipodacioplocamasaslikom`
                     WHERE `KataloskiBroj` LIKE '%".$filterParametar."%'
                     OR `NazivAlbuma` LIKE '%".$filterParametar."%'";
        }
        else
        {
            $upit = "SELECT * FROM `".$this->NazivBazePodataka."`.`svipodacioplocamasaslikom`";
        }

        $this->UcitajSvePoUpitu($upit);
    }
}

?>

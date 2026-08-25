<meta charset="UTF-8">

<img src="images/sredinagore.jpg" width="100%" height="3" alt="" class="flt1 rp_topcornn" /> 

<table style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="white">

<tr>
<td style="width:15%;" align="right" valign="middle">
<font face="Trebuchet MS" color="darkblue" size="2px">
<b>&nbsp;датум: <?php echo date("d.m.Y."); ?></b><br/>
</font>
</td>
<td></td>
<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:15%;"></td>

<td align="center" valign="middle"> 
<font face="Trebuchet MS" color="darkblue" size="5px">
<b>СПИСАК ГРАМОФОНСКИХ ПЛОЧА</b><br/>
</font>
</td>

<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:15%;"></td>

<td align="left">
<br/>
<font face="Trebuchet MS" color="darkblue" size="4px">

<?php
if ($PlocaViewObject->BrojZapisa==0)
{
    echo "НЕМА ЗАПИСА У ТАБЕЛИ!";
}
else
{
    echo "<table style=\"width:95%; padding:0\" align=\"center\" cellspacing=\"0\" cellpadding=\"4\" border=\"1\" bgcolor=\"white\">";
    echo "<tr>";
    echo "<td style=\"width:16%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">КАТАЛОШКИ БРОЈ</font></b></td>";
    echo "<td style=\"width:22%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">НАЗИВ АЛБУМА</font></b></td>";
    echo "<td style=\"width:16%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">ИЗВОЂАЧ</font></b></td>";
    echo "<td style=\"width:14%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">ИЗДАВАЧ</font></b></td>";
    echo "<td style=\"width:10%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">ГОДИНА</font></b></td>";
    echo "<td style=\"width:22%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">МУЗИЧКИ ЖАНР</font></b></td>";
    echo "</tr>";

    for ($RBZapisa = 0; $RBZapisa < $PlocaViewObject->BrojZapisa; $RBZapisa++) 
    {
        $KataloskiBroj = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 0);
        $NazivAlbuma = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 1);
        $Izvodjac = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 2);
        $NazivZanra = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 3);
        $Izdavac = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 5);
        $GodinaIzdanja = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 6);

        echo "<tr>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$KataloskiBroj</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$NazivAlbuma</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$Izvodjac</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$Izdavac</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$GodinaIzdanja</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"3px\">$NazivZanra</font></td>";
        echo "</tr>";
    }

    echo "<tr>";
    echo "<td colspan=\"6\" align=\"right\">";
    echo "<font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">УКУПНО: ".$PlocaViewObject->BrojZapisa."</font>&nbsp;&nbsp;<br/>";
    echo "</td>";
    echo "</tr>";

    echo "</table>";
}

?>

</font>
</td>

<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:15%;"></td>

<td align="right" valign="middle"> 
<?php
echo "<br/><br/>";
echo "<font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">Одговорно лице</font><br/><br/>";
echo "<font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">_______________________</font><br/>";
?>
</td>

<td style="width:5%;"></td>
</tr>

</table>

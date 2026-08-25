<meta charset="UTF-8">

<img src="images/sredinagore.jpg" width="100%" height="3" alt="" class="flt1 rp_topcornn" /> 

<table style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="#D8E7F4">

<tr>
<td style="width:5%;"></td>

<td>
<br/> 
<font face="Trebuchet MS" color="darkblue" size="4px">
<b>СПИСАК ГРАМОФОНСКИХ ПЛОЧА</b><br/><br/>

<form action="ruter.php" method="GET">
<input type="hidden" name="stranica" value="ploce" />
Назив албума: <input type="text" name="filter" />
<input type="submit" name="filtriraj" value="FILTRIRAJ" />
<input type="submit" name="svi" value="SVI" />
</form>
<?php
if (isset($_GET['filtriraj']) && isset($_GET['filter']) && trim($_GET['filter']) !== "") {
    echo "<br/><a href=\"ruter.php?stranica=stampa&amp;filtriraj=1&amp;filter=".urlencode($_GET['filter'])."\"><font face=\"Trebuchet MS\" color=\"darkblue\" size=\"3px\">Штампа филтрираног списка</font></a>";
}
?>
</font>
</td>

<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:5%;"></td>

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
    echo "<table style=\"width:98%; padding:0\" align=\"center\" cellspacing=\"0\" cellpadding=\"3\" border=\"1\" bgcolor=\"#D8E7F4\">";
    echo "<tr>";
    echo "<td style=\"width:8%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">СЛИКА</font></b></td>";
    echo "<td style=\"width:12%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">КАТАЛОШКИ БРОЈ</font></b></td>";
    echo "<td style=\"width:18%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">НАЗИВ АЛБУМА</font></b></td>";
    echo "<td style=\"width:14%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">ИЗВОЂАЧ</font></b></td>";
    echo "<td style=\"width:12%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">ИЗДАВАЧ</font></b></td>";
    echo "<td style=\"width:8%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">ГОДИНА</font></b></td>";
    echo "<td style=\"width:12%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">МУЗИЧКИ ЖАНР</font></b></td>";
    echo "<td style=\"width:8%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">ИЗМЕНА</font></b></td>";
    echo "<td style=\"width:8%;\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">БРИСАЊЕ</font></b></td>";
    echo "</tr>";

    for ($RBZapisa = 0; $RBZapisa < $PlocaViewObject->BrojZapisa; $RBZapisa++) 
    {
        $KataloskiBroj = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 0);
        $NazivAlbuma = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 1);
        $Izvodjac = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 2);
        $NazivZanra = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 3);
        $NazivFajlaSlike = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 4);
        $Izdavac = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 5);
        $GodinaIzdanja = $PlocaViewObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($PlocaViewObject->Kolekcija, $RBZapisa, 6);

        echo "<tr>";

        echo "<td align=\"center\">";

            if ($NazivFajlaSlike != "") {
                echo "<img src=\"SlikePloca/$NazivFajlaSlike\" width=\"45\" height=\"60\">";
            } else {
                echo "-";
            }

        echo "</td>";

        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$KataloskiBroj</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$NazivAlbuma</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$Izvodjac</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$Izdavac</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$GodinaIzdanja</font></td>";
        echo "<td><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">$NazivZanra</font></td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php?stranica=izmenaForm\" method=\"POST\">";
        echo "<input type=\"hidden\" name=\"kataloskiBroj\" value=\"$KataloskiBroj\">";
        echo "<input type=\"submit\" name=\"izmeniPlocu\" value=\"ИЗМЕНИ\" />";
        echo "</form>";
        echo "</td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php?stranica=obrisiPlocu\" method=\"POST\">";
        echo "<input type=\"hidden\" name=\"kataloskiBroj\" value=\"$KataloskiBroj\">";
        echo "<input type=\"submit\" name=\"obrisiPlocu\" value=\"ОБРИШИ\" onclick=\"return confirm('Да ли сте сигурни да желите да обришете плочу?')\"/>";
        echo "</form>";
        echo "</td>";

        echo "</tr>";
    }

    echo "<tr>";
    echo "<td colspan=\"7\" align=\"right\"><b><font face=\"Trebuchet MS\" color:#3F4534 size=\"2px\">УКУПНО: ".$PlocaViewObject->BrojZapisa."&nbsp;&nbsp;</font></b></td>";
    echo "<td></td>";
    echo "<td></td>";
    echo "</tr>";

    echo "</table>";
    echo "<br/><br/>";
}

?>

</font>
</td>

<td style="width:5%;"></td>
</tr>
</table>

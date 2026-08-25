<meta charset="UTF-8">

<img src="images/sredinagore.jpg" width="100%" height="3" alt="" class="flt1 rp_topcornn" /> 

<table style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="#D8E7F4">

<tr>
<td style="width:5%;"></td>

<td>
<br/>
<font face="Trebuchet MS" color="darkblue" size="4px">
<b>ЕВИДЕНЦИЈА НАБАВКИ ГРАМОФОНСКИХ ПЛОЧА</b><br/><br/>

<form action="ruter.php" method="GET">
<input type="hidden" name="stranica" value="nabavke" />
<table style="width:95%;" cellspacing="0" cellpadding="3" border="0">
<tr>
<td><b>Добављач:</b></td>
<td>
<select name="dobavljac">
<option value="">— сви —</option>
<?php
foreach ($dozvoljeniDobavljaci as $dobavljacOpcija) {
    $selected = ($filterDobavljac == $dobavljacOpcija) ? " selected" : "";
    echo "<option value=\"".htmlspecialchars($dobavljacOpcija)."\"".$selected.">".htmlspecialchars($dobavljacOpcija)."</option>";
}
?>
</select>
</td>
<td><b>Датум:</b></td>
<td><input type="date" name="datumNabavke" value="<?php echo htmlspecialchars($filterDatum); ?>" /></td>
<td>
<input type="submit" name="filtriraj" value="FILTRIRAJ" />
<input type="submit" name="svi" value="SVI" />
</td>
</tr>
</table>
</form>
</font>
</td>

<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:5%;"></td>

<td align="left">
<br/>
<font face="Trebuchet MS" color="darkblue" size="3px">

<?php
if (mysqli_num_rows($rezultatNabavke) == 0) {
    echo "Нема евидентираних набавки.";
} else {
    echo "<table style=\"width:98%; padding:0\" align=\"center\" cellspacing=\"0\" cellpadding=\"4\" border=\"1\" bgcolor=\"#FFFFFF\">";
    echo "<tr bgcolor=\"#B7F3FE\">";
    echo "<td><b>Број</b></td>";
    echo "<td><b>Датум</b></td>";
    echo "<td><b>Добављач</b></td>";
    echo "<td><b>Напомена</b></td>";
    echo "<td><b>Укупна вредност</b></td>";
    echo "<td><b>Преглед</b></td>";
    echo "<td><b>Штампа</b></td>";
    echo "<td><b>Измена</b></td>";
    echo "<td><b>Брисање</b></td>";
    echo "</tr>";

    while ($nabavka = mysqli_fetch_assoc($rezultatNabavke)) {
        $IDNabavke = $nabavka['IDNabavke'];

        echo "<tr>";
        echo "<td>".$IDNabavke."</td>";
        echo "<td>".$nabavka['DatumNabavke']."</td>";
        echo "<td>".htmlspecialchars($nabavka['Dobavljac'])."</td>";
        echo "<td>".htmlspecialchars($nabavka['Napomena'])."</td>";
        echo "<td align=\"right\">".number_format((float)$nabavka['UkupnaVrednost'], 2, '.', '')."</td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php\" method=\"GET\">";
        echo "<input type=\"hidden\" name=\"stranica\" value=\"nabavkaDetalj\">";
        echo "<input type=\"hidden\" name=\"id\" value=\"$IDNabavke\">";
        echo "<input type=\"submit\" value=\"ПРЕГЛЕД\">";
        echo "</form>";
        echo "</td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php\" method=\"GET\">";
        echo "<input type=\"hidden\" name=\"stranica\" value=\"stampaJedneNabavke\">";
        echo "<input type=\"hidden\" name=\"id\" value=\"$IDNabavke\">";
        echo "<input type=\"submit\" value=\"ШТАМПА\">";
        echo "</form>";
        echo "</td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php?stranica=nabavkaIzmenaForm\" method=\"POST\">";
        echo "<input type=\"hidden\" name=\"idNabavke\" value=\"$IDNabavke\">";
        echo "<input type=\"submit\" value=\"ИЗМЕНИ\">";
        echo "</form>";
        echo "</td>";

        echo "<td align=\"center\">";
        echo "<form action=\"ruter.php?stranica=obrisiNabavku\" method=\"POST\" onsubmit=\"return confirm('Да ли сте сигурни да желите да обришете целу набавку број $IDNabavke?');\">";
        echo "<input type=\"hidden\" name=\"idNabavke\" value=\"$IDNabavke\">";
        echo "<input type=\"submit\" value=\"ОБРИШИ\">";
        echo "</form>";
        echo "</td>";

        echo "</tr>";
    }

    echo "</table>";
}
?>

</font>
</td>

<td style="width:5%;"></td>
</tr>
</table>

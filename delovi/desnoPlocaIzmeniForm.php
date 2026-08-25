<meta charset="UTF-8">

<img src="images/sredinagore.jpg" width="100%" height="3" alt="" class="flt1 rp_topcornn" /> 

<table style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="#D8E7F4">
<tr>
<td style="width:5%;"></td>

<td align="left">
<br/>

<table style="width:100%;" bgcolor="#D8E7F4" align="center" cellspacing="0" cellpadding="0" border="0">

<tr>
<td style="width:3%;"></td>
<td align="center">
<b><font face="Trebuchet MS" color="black" size="3px">ИЗМЕНА ПОДАТАКА ГРАМОФОНСКЕ ПЛОЧЕ</font></b><br/>
</td>
<td style="width:3%;"></td>
</tr>

<tr>
<td style="width:3%;"></td>
<td align="center"><font color="#D8E7F4" size="1px">.</font></td>
<td style="width:3%;"></td>
</tr>

<tr>
<td style="width:3%;"></td>
<td align="center">

<table style="width:70%;" bgcolor="#D8E7F4" align="center" cellspacing="0" cellpadding="0" border="0">
<form name="FormaZaIzmenuPloce" action="kontroler/akcije/plocaIzmeni.php" method="POST" enctype="multipart/form-data" onsubmit="return proveriUnosPloce();">

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Каталошки број&nbsp;&nbsp;</font></b>
</td>
<td align="left" valign="bottom">
<input name="kataloskiBroj" id="kataloskiBroj" type="text" size="50" maxlength="13"
title="Каталошки број је обавезан и не сме бити дужи од 13 карактера"
value="<?php echo htmlspecialchars($StariKataloskiBroj); ?>" required />
<input type="hidden" name="StariKataloskiBroj" value="<?php echo htmlspecialchars($StariKataloskiBroj); ?>">
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Назив албума&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="naziv" id="naziv" type="text" size="50" maxlength="100"
value="<?php echo htmlspecialchars($StariNaziv); ?>" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Извођач&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="izvodjac" id="izvodjac" type="text" size="50" maxlength="100"
value="<?php echo htmlspecialchars($StariIzvodjac); ?>" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Издавач&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="izdavac" id="izdavac" type="text" size="50" maxlength="100"
value="<?php echo htmlspecialchars($StariIzdavac); ?>" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Година издања&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="godinaIzdanja" id="godinaIzdanja" type="number" size="50" min="1880" max="<?php echo date('Y'); ?>"
value="<?php echo htmlspecialchars($StaraGodinaIzdanja); ?>" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="top">
<b><font face="Trebuchet MS" color="black" size="2px">Музички жанр&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<select name="oznakaZanra" id="oznakaZanra" required tabindex="7">
    <option value="">изаберите...</option>
    <?php
    if ($UkupanBrojZapisa > 0) 
    {                   
        for ($brojacZanrova = 0; $brojacZanrova < $UkupanBrojZapisa; $brojacZanrova++) 
        {
            $oznakaZanra = $ZanrObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisa, $brojacZanrova, 0);               
            $nazivZanra = $ZanrObject->DajVrednostPoRednomBrojuZapisaPoRBPolja($KolekcijaZapisa, $brojacZanrova, 1);

                if ($oznakaZanra == $StaraOznakaZanra) {
                echo "<option value=\"$oznakaZanra\" selected>$nazivZanra</option>";
            } else {
                echo "<option value=\"$oznakaZanra\">$nazivZanra</option>";
            }
        }
    }
    ?>
</select>
<br/>
<font face="Trebuchet MS" color="black" size="2px">Тренутни музички жанр: <?php echo htmlspecialchars($StaraOznakaZanra); ?></font>
<input type="hidden" name="StaraOznakaZanra" value="<?php echo htmlspecialchars($StaraOznakaZanra); ?>">
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td></td>
</tr>

<tr>
<td align="right" valign="top">
<b><font face="Trebuchet MS" color="black" size="2px">Слика плоче&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="nazivFajlaSlike" type="file" size="50" accept=".jpg,.jpeg,.png" /> <br/>
<font face="Trebuchet MS" color="black" size="2px">Стара слика: <?php echo htmlspecialchars($StariNazivFajlaSlike); ?></font>
<input type="hidden" name="StariNazivFajlaSlike" value="<?php echo htmlspecialchars($StariNazivFajlaSlike); ?>">
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" name="snimiButton" value="САЧУВАЈ ИЗМЕНУ" tabindex="3"/>
</td>
</tr>

</form>
</table>

</td>
<td style="width:3%;"></td>
</tr>

<tr>
<td style="width:3%;"></td>
<td align="center"><font color="#D8E7F4" size="1px">.</font></td>
<td style="width:3%;"></td>
</tr>

</table>
</td>

<td style="width:5%;"></td>
</tr>
</table>

<img src="images/sredinadole.jpg" width="100%" height="5" alt="" class="flt1" />

<script>
function proveriUnosPloce() {
    let kataloskiBroj = document.getElementById("kataloskiBroj").value.trim();
    let naziv = document.getElementById("naziv").value.trim();
    let izvodjac = document.getElementById("izvodjac").value.trim();
    let izdavac = document.getElementById("izdavac").value.trim();
    let godinaIzdanja = document.getElementById("godinaIzdanja").value.trim();
    let zanr = document.getElementById("oznakaZanra").value;

    if (kataloskiBroj == "" || kataloskiBroj.length > 13) {
        alert("Каталошки број је обавезан и не сме бити дужи од 13 карактера.");
        return false;
    }

    if (naziv == "" || naziv.length > 100) {
        alert("Назив албума је обавезан и не сме бити дужи од 100 карактера.");
        return false;
    }

    if (izvodjac == "" || izvodjac.length > 100) {
        alert("Извођач је обавезан и не сме бити дужи од 100 карактера.");
        return false;
    }

    if (izdavac == "" || izdavac.length > 100) {
        alert("Издавач је обавезан и не сме бити дужи од 100 карактера.");
        return false;
    }

    let godinaBroj = parseInt(godinaIzdanja, 10);
    let tekucaGodina = new Date().getFullYear();
    if (godinaIzdanja == "" || isNaN(godinaBroj) || godinaBroj < 1880 || godinaBroj > tekucaGodina) {
        alert("Година издања мора бити цео број између 1880 и " + tekucaGodina + ".");
        return false;
    }

    if (zanr == "") {
        alert("Морате изабрати музички жанр.");
        return false;
    }

    return true;
}
</script>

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
<td align="left">
<b><font face="Trebuchet MS" color="black" size="3px">УНОС НОВЕ ГРАМОФОНСКЕ ПЛОЧЕ</font></b><br/>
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

<table style="width:95%;" bgcolor="#D8E7F4" align="center" cellspacing="0" cellpadding="0" border="0">

<form name="FormaZaUnosPloce" action="kontroler/akcije/plocaSnimi.php" method="POST" enctype="multipart/form-data" onsubmit="return proveriUnosPloce();">

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Каталошки број&nbsp;&nbsp;</font></b>
</td>
<td align="left" valign="bottom">
<input name="kataloskiBroj" id="kataloskiBroj" type="text" size="50" maxlength="13"
title="Каталошки број је обавезан и не сме бити дужи од 13 карактера"
placeholder="Унесите каталошки број плоче" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Назив албума&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="naziv" id="naziv" type="text" size="50" maxlength="100"
placeholder="Унесите назив албума" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Извођач&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="izvodjac" id="izvodjac" type="text" size="50" maxlength="100"
placeholder="Унесите извођача" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Издавач&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="izdavac" id="izdavac" type="text" size="50" maxlength="100"
placeholder="Унесите издавача" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Година издања&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="godinaIzdanja" id="godinaIzdanja" type="number" size="50" min="1880" max="<?php echo date('Y'); ?>"
placeholder="Унесите годину издања" required />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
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
            echo "<option value=\"$oznakaZanra\">$nazivZanra</option>";                     
        }
    }
    ?>
</select>
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"></td>
</tr>

<tr>
<td align="right" valign="bottom">
<b><font face="Trebuchet MS" color="black" size="2px">Слика плоче&nbsp;&nbsp;</font><br/></b>
</td>
<td align="left" valign="bottom">
<input name="nazivFajlaSlike" type="file" size="50" accept=".jpg,.jpeg,.png" />
</td>
</tr>

<tr>
<td align="right" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
<td align="left" valign="bottom"><font face="Trebuchet MS" color="#D8E7F4" size="2px">.</font><br/></td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" name="snimiButton" value="САЧУВАЈ" tabindex="3"/>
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
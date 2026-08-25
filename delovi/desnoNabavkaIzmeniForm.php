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
<b><font face="Trebuchet MS" color="black" size="3px">ИЗМЕНА НАБАВКЕ ГРАМОФОНСКИХ ПЛОЧА — број <?php echo htmlspecialchars($NabavkaEntitet->IDNabavke); ?></font></b><br/><br/>
</td>
<td style="width:3%;"></td>
</tr>

<tr>
<td style="width:3%;"></td>
<td align="center">

<form action="kontroler/akcije/nabavkaIzmeni.php" method="POST" onsubmit="return proveriNabavku();">
<input type="hidden" name="idNabavke" value="<?php echo htmlspecialchars($NabavkaEntitet->IDNabavke); ?>">

<table style="width:90%;" bgcolor="#B7F0F7" align="center" cellspacing="0" cellpadding="5" border="1">
<tr>
<td colspan="2" align="left"><b>ПОДАЦИ О НАБАВЦИ</b></td>
</tr>
<tr>
<td align="right"><b>Датум набавке&nbsp;&nbsp;</b></td>
<td align="left"><input type="date" name="datumNabavke" id="datumNabavke" required value="<?php echo htmlspecialchars($NabavkaEntitet->DatumNabavke); ?>"></td>
</tr>
<tr>
<td align="right"><b>Добављач&nbsp;&nbsp;</b></td>
<td align="left">
<select name="dobavljac" id="dobavljac" required>
<option value="">изаберите добављача...</option>
<?php
foreach ($dozvoljeniDobavljaci as $dobavljacOpcija) {
    $selected = ($NabavkaEntitet->Dobavljac == $dobavljacOpcija) ? " selected" : "";
    echo "<option value=\"".htmlspecialchars($dobavljacOpcija)."\"".$selected.">".htmlspecialchars($dobavljacOpcija)."</option>";
}
?>
</select>
</td>
</tr>
<tr>
<td align="right"><b>Напомена&nbsp;&nbsp;</b></td>
<td align="left"><input type="text" name="napomena" size="50" maxlength="255" value="<?php echo htmlspecialchars($NabavkaEntitet->Napomena); ?>"></td>
</tr>
</table>

<br/>

<table id="stavkeTabela" style="width:90%; margin-left:auto; margin-right:auto;" bgcolor="#B7F0F7" align="center" cellspacing="0" cellpadding="5" border="1">
<tr>
<td colspan="5" align="left"><b>СТАВКЕ НАБАВКЕ</b></td>
</tr>
<tr>
<td><b>Грамофонска плоча</b></td>
<td><b>Количина</b></td>
<td><b>Цена</b></td>
<td><b>Укупно</b></td>
<td><b>Акција</b></td>
</tr>

<?php
function DajOptionsPloceZaFormu($ploceLista, $selectedKataloskiBroj)
{
    $options = "<option value=\"\">изаберите плочу...</option>";
    foreach ($ploceLista as $ploca) {
        $selected = ($selectedKataloskiBroj == $ploca['KataloskiBroj']) ? " selected" : "";
        $options .= "<option value='".$ploca['KataloskiBroj']."' data-cena='".$ploca['Cena']."'".$selected.">"
            .$ploca['NazivAlbuma']." - ".$ploca['KataloskiBroj']."</option>";
    }
    return $options;
}

foreach ($NabavkaEntitet->ListaStavki as $stavka) {
    $ukupnoStavke = $stavka->Kolicina * $stavka->Cena;
    $selectedBroj = $stavka->Ploca->KataloskiBroj;
?>
<tr class="stavkaRed">
<td>
<select name="kataloskiBroj[]" class="plocaSelect" required style="width:280px;">
<?php echo DajOptionsPloceZaFormu($ploceLista, $selectedBroj); ?>
</select>
</td>
<td><input type="number" name="kolicina[]" class="kolicinaInput" min="1" max="100" required style="width:90px;" value="<?php echo htmlspecialchars($stavka->Kolicina); ?>"></td>
<td><input type="number" name="cena[]" class="cenaInput" min="1" max="100000" step="0.01" required style="width:90px;" value="<?php echo htmlspecialchars($stavka->Cena); ?>"></td>
<td><input type="text" class="ukupnoInput" readonly style="width:90px;" value="<?php echo number_format((float)$ukupnoStavke, 2, '.', ''); ?>"></td>
<td><button type="button" onclick="obrisiStavku(this)">ОБРИШИ</button></td>
</tr>
<?php } ?>

</table>

<br/>

<table style="width:90%;" align="center">
<tr>
<td align="center">
<button type="button" onclick="dodajStavku()">ДОДАЈ ЈОШ ЈЕДНУ СТАВКУ</button>
<br/><br/>
<input type="submit" value="САЧУВАЈ ИЗМЕНУ">
&nbsp;
<a href="ruter.php?stranica=nabavkaDetalj&id=<?php echo urlencode($NabavkaEntitet->IDNabavke); ?>"><b>Одустани</b></a>
</td>
</tr>
</table>

</form>

</td>
<td style="width:3%;"></td>
</tr>

</table>

</td>
<td style="width:5%;"></td>
</tr>
</table>

<img src="images/sredinadole.jpg" width="100%" height="5" alt="" class="flt1" />

<script>
let optionsPloce = `<?php echo str_replace("`", "\`", $optionsPloce); ?>`;

function postaviDogadjajeZaRed(red) {
    let plocaSelect = red.querySelector(".plocaSelect");
    let kolicinaInput = red.querySelector(".kolicinaInput");
    let cenaInput = red.querySelector(".cenaInput");

    plocaSelect.addEventListener("change", function() {
        let selectedOption = this.options[this.selectedIndex];
        let cena = selectedOption.getAttribute("data-cena");
        if (cena) {
            cenaInput.value = cena;
        }
        izracunajUkupno(red);
    });

    kolicinaInput.addEventListener("input", function() {
        izracunajUkupno(red);
    });

    cenaInput.addEventListener("input", function() {
        izracunajUkupno(red);
    });

    izracunajUkupno(red);
}

function izracunajUkupno(red) {
    let kolicina = parseFloat(red.querySelector(".kolicinaInput").value);
    let cena = parseFloat(red.querySelector(".cenaInput").value);
    let ukupnoInput = red.querySelector(".ukupnoInput");

    if (!isNaN(kolicina) && !isNaN(cena)) {
        ukupnoInput.value = (kolicina * cena).toFixed(2);
    } else {
        ukupnoInput.value = "";
    }
}

function dodajStavku() {
    let tabela = document.getElementById("stavkeTabela");
    let noviRed = document.createElement("tr");
    noviRed.className = "stavkaRed";

    noviRed.innerHTML = `
        <td>
            <select name="kataloskiBroj[]" class="plocaSelect" required style="width:280px;">
                ${optionsPloce}
            </select>
        </td>
        <td>
            <input type="number" name="kolicina[]" class="kolicinaInput" min="1" max="100" required style="width:90px;">
        </td>
        <td>
            <input type="number" name="cena[]" class="cenaInput" min="1" max="100000" step="0.01" required style="width:90px;">
        </td>
        <td>
            <input type="text" class="ukupnoInput" readonly style="width:90px;">
        </td>
        <td>
            <button type="button" onclick="obrisiStavku(this)">ОБРИШИ</button>
        </td>
    `;

    tabela.appendChild(noviRed);
    postaviDogadjajeZaRed(noviRed);
}

function obrisiStavku(dugme) {
    let redovi = document.querySelectorAll(".stavkaRed");
    if (redovi.length <= 1) {
        alert("Набавка мора имати бар једну ставку.");
        return;
    }
    dugme.closest("tr").remove();
}

function proveriNabavku() {
    let datum = document.getElementById("datumNabavke").value;
    let dobavljac = document.getElementById("dobavljac").value;
    let redovi = document.querySelectorAll(".stavkaRed");

    if (datum == "" || dobavljac == "") {
        alert("Морате попунити податке о набавци.");
        return false;
    }

    if (redovi.length == 0) {
        alert("Набавка мора имати бар једну ставку.");
        return false;
    }

    let izabranePloce = [];

    for (let i = 0; i < redovi.length; i++) {
        let ploca = redovi[i].querySelector(".plocaSelect").value;
        let kolicina = parseFloat(redovi[i].querySelector(".kolicinaInput").value);
        let cena = parseFloat(redovi[i].querySelector(".cenaInput").value);

        if (ploca == "" || isNaN(kolicina) || kolicina <= 0 || kolicina > 100 || isNaN(cena) || cena <= 0 || cena > 100000) {
            alert("Морате исправно попунити све ставке набавке.");
            return false;
        }

        if (izabranePloce.indexOf(ploca) !== -1) {
            alert("Иста плоча не може бити унета више пута у оквиру исте набавке.");
            return false;
        }

        izabranePloce.push(ploca);
    }

    return true;
}

document.querySelectorAll(".stavkaRed").forEach(function(red) {
    postaviDogadjajeZaRed(red);
});
</script>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="sr-RS" xml:lang="sr-RS">
<head>
<meta charset="UTF-8">
<title>Набавка грамофонских плоча — Нова набавка</title>
<?php include 'css/stil.php';?>
</head>

<body>

<table class="no-spacing" style="width:100%; padding:0; border-spacing:0;" align="center" cellspacing="0" cellpadding="0" border="0">

<?php include 'delovi/zaglavljewelcome.php';?>

<tr style="padding:0px;">
<td style="width:10%;"></td>

<td align="center" valign="middle" style="width:80%; padding:0"> 

<table class="app-stage" style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="#003366">
<tr>
<td style="width:1%;"></td>

<td style="width:15%;padding:0" valign="top">
<?php include 'delovi/menilevoadmin.php';?>
</td>

<td style="width:1%;"></td>

<td style="width:80%;padding:0" valign="top">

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
<b><font face="Trebuchet MS" color="black" size="3px">НОВА НАБАВКА ГРАМОФОНСКИХ ПЛОЧА</font></b><br/><br/>
</td>
<td style="width:3%;"></td>
</tr>

<tr>
<td style="width:3%;"></td>
<td align="center">

<form action="kontroler/akcije/nabavkaSnimi.php" method="POST" onsubmit="return proveriNabavku();">

<table style="width:90%;" bgcolor="#B7F0F7" align="center" cellspacing="0" cellpadding="5" border="1">
<tr>
<td colspan="2" align="left">
<b>ПОДАЦИ О НАБАВЦИ</b>
</td>
</tr>

<tr>
<td align="right"><b>Датум набавке&nbsp;&nbsp;</b></td>
<td align="left"><input type="date" name="datumNabavke" id="datumNabavke" required></td>
</tr>

<tr>
<td align="right"><b>Добављач&nbsp;&nbsp;</b></td>
<td align="left">
<select name="dobavljac" id="dobavljac" required>
    <option value="">изаберите добављача...</option>
    <option value="Disksont">Disksont</option>
    <option value="Jazz Records Beograd">Jazz Records Beograd</option>
    <option value="Vinilica">Vinilica</option>
    <option value="Gramofon Beograd">Gramofon Beograd</option>
    <option value="Big Bang Music Store">Big Bang Music Store</option>
</select>
</td>
</tr>

<tr>
<td align="right"><b>Напомена&nbsp;&nbsp;</b></td>
<td align="left">
<input type="text" name="napomena" size="50" maxlength="255" value="Redovna nabavka gramofonskih ploca">
</td>
</tr>
</table>

<br/>

<table id="stavkeTabela" style="width:90%; margin-left:auto; margin-right:auto;" bgcolor="#B7F0F7" align="center" cellspacing="0" cellpadding="5" border="1">

<tr>
<td colspan="5" align="left">
<b>СТАВКЕ НАБАВКЕ</b>
</td>
</tr>

<tr>
<td><b>Грамофонска плоча</b></td>
<td><b>Количина</b></td>
<td><b>Цена</b></td>
<td><b>Укупно</b></td>
<td><b>Акција</b></td>
</tr>

<tr class="stavkaRed">
<td>
<select name="kataloskiBroj[]" class="plocaSelect" required style="width:280px;">
<?php echo $optionsPloce; ?>
</select>
</td>

<td>
<input type="number" name="kolicina[]" class="kolicinaInput" min="1" required style="width:90px;">
</td>

<td>
<input type="number" name="cena[]" class="cenaInput" min="1" step="0.01" required style="width:90px;">
</td>

<td>
<input type="text" class="ukupnoInput" readonly style="width:90px;">
</td>

<td>
<button type="button" onclick="obrisiStavku(this)">ОБРИШИ</button>
</td>
</tr>

</table>

<br/>

<table style="width:90%;" align="center">
<tr>
<td align="center">
<button type="button" onclick="dodajStavku()">ДОДАЈ ЈОШ ЈЕДНУ СТАВКУ</button>
<br/><br/>
<input type="submit" value="САЧУВАЈ НАБАВКУ">
</td>
</tr>
</table>

</form>

</td>
<td style="width:3%;"></td>
</tr>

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

</td>

<td style="width:1%;"></td>
</tr>
</table>

</td>

<td style="width:10%;"></td>
</tr>

<?php include 'delovi/footer.php';?>

</table>

<script>
let optionsPloce = `<?php echo str_replace("`", "\`", $optionsPloce); ?>`;

function postaviDogadjajeZaRed(red) {
    let plocaSelect = red.querySelector(".plocaSelect");
    let kolicinaInput = red.querySelector(".kolicinaInput");
    let cenaInput = red.querySelector(".cenaInput");

    plocaSelect.addEventListener("change", function() {
        let selectedOption = this.options[this.selectedIndex];
        let cena = selectedOption.getAttribute("data-cena");

        cenaInput.value = cena;
        izracunajUkupno(red);
    });

    kolicinaInput.addEventListener("input", function() {
        izracunajUkupno(red);
    });

    cenaInput.addEventListener("input", function() {
        izracunajUkupno(red);
    });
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
            <input type="number" name="kolicina[]" class="kolicinaInput" min="1" required style="width:90px;">
        </td>
        <td>
            <input type="number" name="cena[]" class="cenaInput" min="1" step="0.01" required style="width:90px;">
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

let prviRed = document.querySelector(".stavkaRed");
postaviDogadjajeZaRed(prviRed);
</script>

</body>
</html>

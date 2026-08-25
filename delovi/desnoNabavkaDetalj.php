<meta charset="UTF-8">

<img src="images/sredinagore.jpg" width="100%" height="3" alt="" class="flt1 rp_topcornn" /> 

<table style="width:100%; padding:0" align="center" cellspacing="0" cellpadding="0" border="0" bgcolor="#D8E7F4">

<tr>
<td style="width:5%;"></td>

<td>
<br/>
<font face="Trebuchet MS" color="darkblue" size="4px">
<b>ДОКУМЕНТ О НАБАВЦИ ГРАМОФОНСКИХ ПЛОЧА</b><br/><br/>
</font>
</td>

<td style="width:5%;"></td>
</tr>

<tr>
<td style="width:5%;"></td>

<td align="left">

<?php if ($nabavka == null) { ?>
<font face="Trebuchet MS" color="darkblue" size="3px">Набавка не постоји.</font>
<?php } else { ?>

<table style="width:95%; padding:0; margin-bottom:20px;" align="center" cellspacing="0" cellpadding="5" border="1" bgcolor="#FFFFFF">
<tr bgcolor="#B7F3FE">
<td colspan="8">
<font face="Trebuchet MS" color="black" size="3px">
<b>Набавка број: <?php echo $nabavka['IDNabavke']; ?></b><br/>
Датум: <?php echo $nabavka['DatumNabavke']; ?><br/>
Добављач: <?php echo htmlspecialchars($nabavka['Dobavljac']); ?><br/>
Напомена: <?php echo htmlspecialchars($nabavka['Napomena']); ?>
</font>
</td>
</tr>

<tr bgcolor="#D8E7F4">
<td><b>Каталошки број</b></td>
<td><b>Назив албума</b></td>
<td><b>Извођач</b></td>
<td><b>Издавач</b></td>
<td><b>Година</b></td>
<td><b>Количина</b></td>
<td><b>Цена</b></td>
<td><b>Укупно</b></td>
</tr>

<?php
$ukupnoNabavka = 0;

while ($stavka = mysqli_fetch_assoc($rezultatStavke)) {
    $ukupnoNabavka += $stavka['Ukupno'];
?>
<tr>
<td><?php echo $stavka['KataloskiBroj']; ?></td>
<td><?php echo htmlspecialchars($stavka['NazivAlbuma']); ?></td>
<td><?php echo htmlspecialchars($stavka['Izvodjac']); ?></td>
<td><?php echo htmlspecialchars(isset($stavka['Izdavac']) ? $stavka['Izdavac'] : ""); ?></td>
<td><?php echo htmlspecialchars(isset($stavka['GodinaIzdanja']) ? $stavka['GodinaIzdanja'] : ""); ?></td>
<td><?php echo $stavka['Kolicina']; ?></td>
<td><?php echo $stavka['Cena']; ?></td>
<td><?php echo number_format((float)$stavka['Ukupno'], 2, '.', ''); ?></td>
</tr>
<?php } ?>

<tr>
<td colspan="7" align="right"><b>Укупна вредност набавке:</b></td>
<td><b><?php echo number_format((float)$ukupnoNabavka, 2, '.', ''); ?></b></td>
</tr>
</table>

<table style="width:95%;" align="center" cellspacing="0" cellpadding="5" border="0">
<tr>
<td>
<form action="ruter.php?stranica=nabavkaIzmenaForm" method="POST" style="display:inline;">
<input type="hidden" name="idNabavke" value="<?php echo $nabavka['IDNabavke']; ?>">
<input type="submit" value="ИЗМЕНИ НАБАВКУ">
</form>
&nbsp;
<a href="ruter.php?stranica=nabavke"><b>Повратак на листу</b></a>
</td>
</tr>
</table>

<?php } ?>

</td>

<td style="width:5%;"></td>
</tr>
</table>

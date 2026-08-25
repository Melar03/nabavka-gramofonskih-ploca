<meta charset="UTF-8">

<?php if ($nabavka == null) { ?>

<table style="width:90%; margin:40px auto; border-collapse:collapse;" cellspacing="0" cellpadding="8" border="0">
<tr>
<td align="center">
<font face="Times New Roman" size="4">Narudžbenica nije pronađena ili broj nije ispravno prosleđen.</font>
</td>
</tr>
</table>

<?php } else { ?>

<table style="width:96%; max-width:1100px; margin:20px auto 0 auto; border-collapse:collapse; background:#FFFFFF;" cellspacing="0" cellpadding="0" border="1" bordercolor="#000000">

<tr>
<td align="center" style="padding:14px 10px 10px 10px;">
<font face="Times New Roman" size="5"><b>NARUDŽBENICA GRAMOFONSKIH PLOČA</b></font>
</td>
</tr>

<tr>
<td style="padding:0;">

<table style="width:100%; border-collapse:collapse;" cellspacing="0" cellpadding="8" border="0">
<tr>
<td width="50%" valign="top" style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
<font face="Times New Roman" size="3">Broj narudžbenice: <b><?php echo htmlspecialchars($nabavka['IDNabavke']); ?></b></font>
</td>
<td width="50%" valign="top" style="border-bottom:1px solid #000000;">
<font face="Times New Roman" size="3">Datum nabavke: <b><?php echo htmlspecialchars($nabavka['DatumNabavke']); ?></b></font>
</td>
</tr>
<tr>
<td colspan="2" valign="top" style="border-bottom:1px solid #000000;">
<font face="Times New Roman" size="3">Dobavljač:<br/>
<b><?php echo htmlspecialchars($nabavka['Dobavljac']); ?></b>
</font>
</td>
</tr>
<tr>
<td colspan="2" valign="top">
<font face="Times New Roman" size="3">Napomena:<br/>
<?php
$napomenaTekst = isset($nabavka['Napomena']) ? trim($nabavka['Napomena']) : "";
echo ($napomenaTekst === "") ? "&nbsp;" : htmlspecialchars($napomenaTekst);
?>
</font>
</td>
</tr>
</table>

</td>
</tr>

<tr>
<td align="center" style="padding:12px 8px 8px 8px;">
<font face="Times New Roman" size="4"><b>STAVKE NARUDŽBENICE</b></font>
</td>
</tr>

<tr>
<td style="padding:0 0 0 0;">

<table style="width:100%; border-collapse:collapse;" cellspacing="0" cellpadding="5" border="1" bordercolor="#000000">
<tr>
<td width="5%" align="center"><font face="Times New Roman" size="2"><b>R.br.</b></font></td>
<td width="22%" align="center"><font face="Times New Roman" size="2"><b>Gramofonska ploča<br/>/ naziv albuma</b></font></td>
<td width="16%" align="center"><font face="Times New Roman" size="2"><b>Izvođač</b></font></td>
<td width="14%" align="center"><font face="Times New Roman" size="2"><b>Izdavač</b></font></td>
<td width="10%" align="center"><font face="Times New Roman" size="2"><b>Godina<br/>izdanja</b></font></td>
<td width="9%" align="center"><font face="Times New Roman" size="2"><b>Količina</b></font></td>
<td width="12%" align="center"><font face="Times New Roman" size="2"><b>Cena</b></font></td>
<td width="12%" align="center"><font face="Times New Roman" size="2"><b>Vrednost</b></font></td>
</tr>

<?php
$redniBroj = 0;
$ukupnaVrednostNabavke = 0;

foreach ($stavkeNabavke as $stavka) {
    $redniBroj++;
    $kolicina = (float)$stavka['Kolicina'];
    $cena = (float)$stavka['Cena'];
    $vrednost = isset($stavka['Ukupno']) ? (float)$stavka['Ukupno'] : ($kolicina * $cena);
    $ukupnaVrednostNabavke += $vrednost;

    $nazivAlbuma = isset($stavka['NazivAlbuma']) ? $stavka['NazivAlbuma'] : "";
    $izvodjac = isset($stavka['Izvodjac']) ? $stavka['Izvodjac'] : "";
    $izdavac = isset($stavka['Izdavac']) ? $stavka['Izdavac'] : "";
    $godinaIzdanja = isset($stavka['GodinaIzdanja']) ? $stavka['GodinaIzdanja'] : "";
?>
<tr>
<td align="center"><font face="Times New Roman" size="2"><?php echo $redniBroj; ?></font></td>
<td align="left"><font face="Times New Roman" size="2"><?php echo htmlspecialchars($nazivAlbuma); ?></font></td>
<td align="left"><font face="Times New Roman" size="2"><?php echo htmlspecialchars($izvodjac); ?></font></td>
<td align="left"><font face="Times New Roman" size="2"><?php echo htmlspecialchars($izdavac); ?></font></td>
<td align="center"><font face="Times New Roman" size="2"><?php echo htmlspecialchars((string)$godinaIzdanja); ?></font></td>
<td align="center"><font face="Times New Roman" size="2"><?php echo htmlspecialchars($stavka['Kolicina']); ?></font></td>
<td align="right"><font face="Times New Roman" size="2"><?php echo number_format($cena, 2, ',', '.'); ?></font></td>
<td align="right"><font face="Times New Roman" size="2"><?php echo number_format($vrednost, 2, ',', '.'); ?></font></td>
</tr>
<?php } ?>

<?php
if ($redniBroj == 0) {
?>
<tr>
<td colspan="8" align="center"><font face="Times New Roman" size="2">Nema stavki.</font></td>
</tr>
<?php } ?>

</table>

</td>
</tr>

<tr>
<td style="padding:12px 10px;">
<font face="Times New Roman" size="3"><b>Ukupna vrednost nabavke:</b> <?php echo number_format((float)$ukupnaVrednostNabavke, 2, ',', '.'); ?></font>
</td>
</tr>

<tr>
<td style="padding:12px 10px 18px 10px;">
<font face="Times New Roman" size="3">Narudžbenicu evidentirao: <b><?php echo htmlspecialchars($evidentirao); ?></b></font>
</td>
</tr>

</table>

<?php } ?>

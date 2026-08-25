<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="sr-RS" xml:lang="sr-RS">
<head>
<meta charset="UTF-8">
<title>Narudžbenica gramofonskih ploča</title>
<style>
body {
    margin: 0;
    padding: 0;
    background: #FFFFFF;
    color: #000000;
}
.no-print {
    text-align: center;
    padding: 12px 0 8px 0;
}
@media print {
    .no-print {
        display: none !important;
    }
    body {
        background: #FFFFFF;
        margin: 0;
    }
    @page {
        size: A4 portrait;
        margin: 12mm 10mm;
    }
}
</style>
</head>
<body>

<div class="no-print">
<button type="button" onclick="window.print()">ŠTAMPAJ</button>
&nbsp;
<a href="ruter.php?stranica=nabavke">Povratak na listu nabavki</a>
</div>

<?php include 'delovi/desnoNabavkaStampa.php'; ?>

</body>
</html>

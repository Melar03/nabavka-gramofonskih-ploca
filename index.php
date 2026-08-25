<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["korisnik"])) {
    header('Location: ruter.php?stranica=welcome');
} else {
    header('Location: ruter.php?stranica=prijava');
}
exit();

<?php
header("Content-Type: application/json; charset=UTF-8");

$akcija = isset($_GET['akcija']) ? $_GET['akcija'] : "";

switch ($akcija) {

    case "ploce":
        require "ploce.php";
        break;

    case "ploca":
        require "ploca.php";
        break;

    default:
        echo json_encode(array(
            "poruka" => "Nepoznata REST akcija",
            "dozvoljene_akcije" => array(
                "ploce",
                "ploca"
            )
        ), JSON_UNESCAPED_UNICODE);
        break;
}
?>

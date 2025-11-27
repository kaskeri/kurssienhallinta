<?php
include("yhteys.php");

$annettuetunimi  = $_POST["opiskelijan_etunimi"];
$annettusukunimi = $_POST["opiskelijan_sukunimi"];
$annettusyntymapaiva = $_POST["opiskelijan_syntymäpäivä"];
$annettuvuosikurssi = $_POST["vuosikurssi"];


$sql = "INSERT INTO opiskelijat (opiskelijan_etunimi, opiskelijan_sukunimi, opiskelijan_syntymäpäivä, vuosikurssi)
        VALUES (:annettuetunimi, :annettusukunimi, :annettusyntymapaiva, :annettuvuosikurssi)";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        "annettuetunimi"  => $annettuetunimi,
        "annettusukunimi" => $annettusukunimi,
        "annettusyntymapaiva" => $annettusyntymapaiva,
        "annettuvuosikurssi" => $annettuvuosikurssi
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuetunimi $annettusukunimi lisätty!";
?>


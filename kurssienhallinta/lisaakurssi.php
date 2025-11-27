<?php
include("yhteys.php");

$annettunimi  = $_POST["Nimi"];
$annettukuvaus = $_POST["Kuvaus"];
$annettualkupv    = $_POST["alkupv"];
$annettuloppupv    = $_POST["loppupv"];
$annettuopettaja    = $_POST["opettaja_id"];
$annettutila    = $_POST["tila_id"];
$sql = "INSERT INTO kurssit (Nimi, Kuvaus, Alkupäivä, Loppupäivä, opettaja_id, tila_id)
        VALUES (:annettunimi, :annettukuvaus, :annettualkupv, :annettuloppupv, :annettuopettaja, :annettutila)";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        "annettunimi"  => $annettunimi,
        "annettukuvaus" => $annettukuvaus,
        "annettualkupv"     => $annettualkupv,
        "annettuloppupv"     => $annettuloppupv,
        "annettuopettaja"     => $annettuopettaja,
        "annettutila"     => $annettutila,
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Kurssi $annettunimi lisätty!";
?>
<a href="listaa2.php">Takasin</a>


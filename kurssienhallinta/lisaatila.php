<?php
include("yhteys.php");

$annettunimi = $_POST["tilan_nimi"];
$annettukapasiteetti = $_POST["tilan_kapasiteetti"];



$sql = "INSERT INTO tilat (Nimi, Kapasiteetti)
        VALUES (:annettunimi, :annettukapasiteetti)";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        "annettunimi"  => $annettunimi,
        "annettukapasiteetti" => $annettukapasiteetti
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Tila $annettunimi lisätty!";
?>


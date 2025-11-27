<?php
include("yhteys.php");

$annettuopiskelija  = $_POST["opiskelija"];
$annettukurssi = $_POST["kurssi"];
$annettupv     = $_POST["kirjautumispv"];

$sql = "INSERT INTO kurssikirjautumiset (opiskelija_id, kurssi_id, kirjautumispaiva)
        VALUES (:annettuopiskelija, :annettukurssi, :annettupv)";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ":annettuopiskelija"  => $annettuopiskelija,
        ":annettukurssi" => $annettukurssi,
        ":annettupv"     => $annettupv
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuopiskelija lisätty kurssille $annettukurssi!";
?>
<a href="listaa2.php">Takasin</a>


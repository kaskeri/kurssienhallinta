<?php
include("yhteys.php");

$annettunimi = $_POST["Nimi"];

$sql = "DELETE FROM kurssit WHERE Nimi = :annettunimi";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
    ':annettunimi' => $annettunimi
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Kurssi $annettunimi poistettu!";
?>
<a href="listaa2.php">Takasin</a>


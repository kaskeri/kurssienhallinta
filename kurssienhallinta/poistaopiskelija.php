<?php
include("yhteys.php");

$annettuetunimi  = $_POST["opiskelijan_etunimi"];

$sql = "DELETE FROM opiskelijat WHERE opiskelijan_etunimi = :annettuetunimi";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
    ':annettuetunimi' => $annettuetunimi
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuetunimi poistettu!";
?>
<a href="listaa2.php">Takasin</a>


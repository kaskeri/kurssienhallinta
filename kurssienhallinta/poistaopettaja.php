<?php
include("yhteys.php");

$annettuetunimi  = $_POST["opettajan_etunimi"];

$sql = "DELETE FROM opettajat WHERE opettajan_etunimi = :annettuetunimi";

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


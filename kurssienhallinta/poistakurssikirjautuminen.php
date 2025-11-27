<?php
include("yhteys.php");

$annettuid  = $_POST["kirjautumisid"];

$sql = "DELETE FROM kurssikirjautumiset WHERE kirjautumistunnus = :annettuid";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
    ':annettuid' => $annettuid
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuid poistettu!";
?>
<a href="listaa2.php">Takasin</a>


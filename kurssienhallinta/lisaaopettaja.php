<?php
include("yhteys.php");

$annettuetunimi  = $_POST["opettajan_etunimi"];
$annettusukunimi = $_POST["opettajan_sukunimi"];
$annettuaine     = $_POST["aine"];

$sql = "INSERT INTO opettajat (opettajan_etunimi, opettajan_sukunimi, aine)
        VALUES (:annettuetunimi, :annettusukunimi, :annettuaine)";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        "annettuetunimi"  => $annettuetunimi,
        "annettusukunimi" => $annettusukunimi,
        "annettuaine"     => $annettuaine
    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuetunimi $annettusukunimi lisätty!";
?>
<a href="listaa2.php">Takasin</a>


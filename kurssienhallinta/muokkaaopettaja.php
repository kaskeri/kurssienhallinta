<?php
include("yhteys.php");

$vanhaetunimi = $_POST['opettajan_vanhaetunimi'];
$annettuetunimi    = $_POST['opettajan_uusietunimi'];
$annettusukunimi   = $_POST['opettajan_uusisukunimi'];
$annettuaine       = $_POST['opettajan_uusiaine'];

$sql = "UPDATE opettajat
        SET opettajan_etunimi = :etunimi,
            opettajan_sukunimi = :sukunimi,
            Aine = :aine
        WHERE opettajan_etunimi = :vanhaetunimi";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':etunimi'  => $annettuetunimi,
        ':sukunimi' => $annettusukunimi,
        ':aine'     => $annettuaine,
        ':vanhaetunimi'       => $vanhaetunimi

    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Käyttäjä $annettuetunimi $annettusukunimi muokattu!";
?>
<a href="listaa2.php">Takaisin</a>


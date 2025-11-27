<?php
include("yhteys.php");

$vanhaid = $_POST['vanhaid'];
$annettuopiskelija    = $_POST['uusiopiskelija'];
$annettukurssi   = $_POST['uusikurssi'];
$annettukirjautumispv       = $_POST['uusikirjautumispv'];

$sql = "UPDATE kurssikirjautumiset
        SET opiskelija_id = :opiskelija,
            kurssi_id = :kurssi,
            kirjautumispaiva = :kirjautumispv
        WHERE kirjautumistunnus = :vanhaid";

try {
    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':opiskelija'  => $annettuopiskelija,
        ':kurssi' => $annettukurssi,
        ':kirjautumispv'     => $annettukirjautumispv,
        ':vanhaid'       => $vanhaid

    ]);
} catch (PDOException $e) {
    die("VIRHE: " . $e->getMessage());
}

echo "Kirjautuminen (Opiskelija $annettuopiskelija), (Kurssi $annettukurssi) muokattu!";
?>
<a href="listaa2.php">Takaisin</a>


<?php
include("yhteys.php");

$kurssi_id = $_POST['kurssi_id'] ?? null;

if ($kurssi_id) {
    $sql = "
SELECT 
    c.Nimi AS KurssiNimi,
    c.kuvaus,
    c.Loppupäivä,
    c.Alkupäivä,
    o.opettajan_etunimi AS OpettajaNimi,
    t.nimi AS TilanNimi,
    
    -- OSALLISTUJAT:
    p.Opiskelijan_etunimi AS OpiskelijaEtunimi,
    p.Opiskelijan_sukunimi AS OpiskelijaSukunimi,
    p.Vuosikurssi AS Vuosikurssi

FROM opettajat o
LEFT JOIN kurssit c 
       ON c.opettaja_id = o.tunnusnumero
LEFT JOIN kurssikirjautumiset ks 
       ON ks.kurssi_id = c.Tunnus
LEFT JOIN opiskelijat p 
       ON p.opiskelijanumero = ks.Opiskelija_id
LEFT JOIN tilat t 
       ON t.Tunnus = c.tila_id
WHERE c.Tunnus = :id;


    ";

    $stmt = $yhteys->prepare($sql);
    $stmt->bindParam(':id', $kurssi_id, PDO::PARAM_INT);
    $stmt->execute();
    $tulokset = $stmt->fetchAll(PDO::FETCH_ASSOC);
    

if ($tulokset) {
    echo "Kurssin nimi: " . htmlspecialchars($tulokset[0]['KurssiNimi']) . "<br>";
    echo "Kurssin kuvaus: " . htmlspecialchars($tulokset[0]['kuvaus']) . "<br><br>";
    echo "Aloituspäivä: " . htmlspecialchars($tulokset[0]['Alkupäivä']) . "<br>";
    echo "Lopetuspäivä: " . htmlspecialchars($tulokset[0]['Loppupäivä']) . "<br>";

    echo "Tiedot:<br>";
    echo "Opettajan nimi: " . htmlspecialchars($tulokset[0]['OpettajaNimi']) . "<br>";

    $opiskelijat = 0;
    foreach ($tulokset as $rivi) {
        if (!empty($rivi['OpiskelijaEtunimi'])) {
            echo "Opiskelija: " . htmlspecialchars($rivi['OpiskelijaEtunimi']) . " " . htmlspecialchars($rivi['OpiskelijaSukunimi']) . ", vuosikurssi: " . htmlspecialchars($rivi['Vuosikurssi']) . "<br>";
            $opiskelijat++;
        }
    }

    echo "Opiskelijoita yhteensä: $opiskelijat<br><br>";
} else {
    echo "Kurssia ei löytynyt.";
}
}
?>
<a href="listaa2.php">Takaisin</a>
<br><br>
<a href="muokkaakurssi.html">Muokkaa</a>

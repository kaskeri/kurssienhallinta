<?php
include("yhteys.php");

$tila_id = $_POST['tila_id'] ?? null;

if ($tila_id) {

    $sql = "
        SELECT 
            t.nimi AS TilanNimi,
            t.kapasiteetti,
            k.Nimi AS KurssiNimi,
            o.opettajan_etunimi AS Opettaja,
            k.Alkupäivä,
            k.Loppupäivä,
            COUNT(c.Opiskelija_id) AS osallistujat
        FROM kurssit k
        LEFT JOIN tilat t ON k.tila_id = t.Tunnus
        LEFT JOIN opettajat o ON k.opettaja_id = o.tunnusnumero
        LEFT JOIN kurssikirjautumiset c ON c.kurssi_id = k.Tunnus
        WHERE t.Tunnus = :tila_id
        GROUP BY 
            t.nimi, t.kapasiteetti,
            k.Nimi, o.opettajan_etunimi,
            k.Alkupäivä, k.Loppupäivä
    ";

    $stmt = $yhteys->prepare($sql);
    $stmt->bindParam(':tila_id', $tila_id, PDO::PARAM_INT);
    $stmt->execute();
    $tulokset = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($tulokset) {
        echo "Tilan nimi: " . htmlspecialchars($tulokset[0]['TilanNimi']) . "<br>";
        echo "Kapasiteetti: " . htmlspecialchars($tulokset[0]['kapasiteetti']) . "<br><br>";

        foreach ($tulokset as $rivi) {
            if ($rivi['KurssiNimi']) {
                echo "Kurssin nimi: " . htmlspecialchars($rivi['KurssiNimi']) . "<br>";
                echo "Osallistujien määrä: " . htmlspecialchars($rivi['osallistujat']);
                   if ($rivi['osallistujat'] > $rivi['kapasiteetti']) {echo "⚠️";}
                echo "<br>" . "Opettaja: " . htmlspecialchars($rivi['Opettaja']) . "<br>"
                   . "Alkupäivä: " . htmlspecialchars($rivi['Alkupäivä']) . "<br>"
                   . "Loppupäivä: " . htmlspecialchars($rivi['Loppupäivä']) . "<br><br>";
            }
        }
    } else {
        echo "Tilassa ei ole kursseja.";
    }

} else {
    echo "Tilaa ei valittu.";
}
?>

<a href="listaa2.php">Takaisin</a>
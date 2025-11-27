<?php
include("yhteys.php");

$id = $_POST['Tunnus'];
$annettunimi        = $_POST['uusinimi'];
$annettukuvaus      = $_POST['uusikuvaus'];
$annettualku        = $_POST['uusialku'];
$annettuloppu       = $_POST['uusiloppu'];
$annettuopettaja    = $_POST['uusiopettaja'];
$annettutila        = $_POST['uusitila'];

if (!empty($annettunimi)){
    $sql = "UPDATE kurssit
            SET Nimi = :nimi
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':nimi' => $annettunimi,
        ':id'   => $id
    ]);
} 

if (!empty($annettukuvaus)){
    $sql = "UPDATE kurssit
            SET Kuvaus = :kuvaus
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':kuvaus' => $annettukuvaus,
        ':id'     => $id
    ]);
}

if (!empty($annettualku)){
    $sql = "UPDATE kurssit
            SET Alkupäivä = :alku
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':alku' => $annettualku,
        ':id'   => $id
    ]);
}

if (!empty($annettuloppu)){
    $sql = "UPDATE kurssit
            SET Loppupäivä = :loppu
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':loppu' => $annettuloppu,
        ':id'    => $id
    ]);
}

if (!empty($annettuopettaja)){
    $sql = "UPDATE kurssit
            SET opettaja_id = :opettaja
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':opettaja' => $annettuopettaja,
        ':id'       => $id
    ]);
}

if (!empty($annettutila)){
    $sql = "UPDATE kurssit
            SET tila_id = :tila
            WHERE Tunnus = :id";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':tila' => $annettutila,
        ':id'   => $id
    ]);
}

echo "Kurssi $id muokattu!";
?>
<a href="listaa2.php">Takaisin</a>

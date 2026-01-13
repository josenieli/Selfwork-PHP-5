<?php   

$numbers = [5, 10, 13, 2, 12, 3, 6, 18, 14];

$somma_pari = 0;
$conteggio_pari = 0;

foreach ($numbers as $number) {
    if ($number % 2 == 0){
        $somma_pari += $number;
        $conteggio_pari ++;
    }
}


if ($conteggio_pari > 0) {
    $media = $somma_pari / $conteggio_pari;
    echo "Numeri pari trovati: " . $conteggio_pari . "\n";
    echo "Media pari: " . $media;
} else {
    echo "Nessun numero pari.";
}
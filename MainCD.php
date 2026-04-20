<?php
    require_once ('class.Product.php');
    require_once ('class.CDMusic.php');
    require_once ('class.CDCabinet.php'); 

    $cdlagu1 = new CDMusic("penyanyi grup 1", 100000, 0.1, "Artist 1", "Nasyid Indonesia ");
    $cdlagu2 = new CDMusic("penyanyi grup 2", 150000, 0.15, "Artist 2", "Nasyid malaysia");
    $cdCabinet1 = new CDCabinet(200000, 0.1, 50, "alumunium Rack");

    echo "CD Album Shotul Harakah: " . $cdlagu1->getName() . "<br><br>";
    echo "Price (pajak 10%) : " . "Rp" . number_format($cdlagu1->getPrice(), 0, ) . "<br>";
    echo "Discount (+5%) : " . ($cdlagu1->getDiscount() * 100) . "%<br>";
    echo "Artist : " . $cdlagu1->getArtist() . "<br>";
    echo "Genre : " . $cdlagu1->getGenre() . "<br><br>";

    echo "CD Album Nasyid Raihan  : " . $cdlagu2->getName() . "<br><br>";
    echo "Price (pajak 10%) : " . "Rp" . number_format($cdlagu2->getPrice(), 0, ) . "<br>";
    echo "Discount (+5%) : " . ($cdlagu2->getDiscount() * 100) . "%<br>";
    echo "Artist : " . $cdlagu2->getArtist() . "<br>";
    echo "Genre : " . $cdlagu2->getGenre() . "<br><br>";

    echo "CD Cabinet 1 : " . "<br><br>";
    echo "Price (pajak 15%) : " . "Rp" . number_format($cdCabinet1->getPrice(), 0, ) . "<br>";
    echo "Discount : " . ($cdCabinet1->getDiscount() * 100) . "%<br>";
    echo "Capacity : " . $cdCabinet1->getCapacity() . "<br>";
    echo "Model : " . $cdCabinet1->getModel() . "<br>";
?>
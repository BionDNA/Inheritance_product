<?php
class CDMusic extends product{
    private $artist;
    private $genre;

    function __construct($name, $price, $discount, $artist, $genre){
    $this->name = $name;
    $this->price = $price + ($price * 0.1);
    $this->discount = $discount + 0.05;
    $this->artist = $artist;
    $this->genre = $genre;
    }

    public function getArtist()
    {
    return $this->artist;
    }
    public function setArtist($artist)
    {
    $this->artist = $artist;
    }
    public function getGenre()
    {
    return $this->genre;
    }
    public function setGenre($genre)
    {
    $this->genre = $genre;
    }
    }
?>
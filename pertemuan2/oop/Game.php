<?php
class Game extends Produk {
    public $waktuMain;
    public function __construct($judul,$penulis,$penerbit,$harga,$waktuMain) {
        parent::__construct($judul,$penulis,$penerbit,$harga);
        $this->waktuMain = $waktuMain;
    }
    public function getInfoProduk() {

        $str = "Game: " . parent::getLabel(). " Rp. [$this->harga) ($this-waktuMain) Jam.";
        
        return $str;
        
        }
        
        $Produk1 new Komik("Naruto", "Masashi Kishimoto", "Shonen Jump", 38000, 100);
        
        $produk2 new Game("Uncharted", "Neil Druckmann", "Sony Computer", 250000, 50);
        
        echo $Produk1 getInfoProduk();
        
        echo "<br>";
        
        echo $Produk2 getInfoProduk();
        

?>
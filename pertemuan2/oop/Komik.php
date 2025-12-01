<?php
class Komik extends Produk {
    public $jumlahLaman;
    public function __construct($judul, $penulis, $penerbit, $harga, $jumlahLaman) {
        parent::__construct($judul, $penulis, $penerbit, $harga);
        $this->jumlahLaman = $jumlahLaman;
    }
    public function getInfoProduk() {
        $str = "Komik :".parent::getlabel(). "|Rp. {this->harga} - {$this->jumlahLaman} Halaman.";
        return $str;
    }
}

?>
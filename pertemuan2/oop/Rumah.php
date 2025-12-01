<?php

class Rumah {
    
    public $warna;
    public $jumlahKamar;
    public $jumlahOrang;

    //public function __construct($warnaAwal,$kamarAwal,$orangAwal) {
      //  $this->warna = $warnaAwal;
      //  $this->jumlahKamar = $kamarAwal;
        //$this->jumlahOrang = $orangAwal;
    }

    

    //public function kunciPintu() {
      //  return "Pintu sudah dikunci!";
   // }
    //public function gantiWarna($warnaBaru) {
      //  $this->warna = $warnaBaru;
        //return "Warna rumah berhasil diubah menjadi" . $this->warna;
    //}
//}

function pasangListrik(Rumah $dataRumah) {
    return "Listrik sedang dipasang di rumah ". $dataRumah->warna.
    "Yang berjumlah orang". $dataRumah->jumlahOrang;
}
$rumahSaya = new Rumah ("Biru", "Tujuh Orang");
echo pasangListrik($rumahSaya);
echo "<br>";
$teksBiasa = "ini cuma string";
//$rumahSaya = new Rumah("Biru", 4, "10 Orang");
//$rumahTetangga = new Rumah("Kuning", 5, "7 Orang");

//echo "Warna Rumah Saya:". $rumahSaya->warna;
//echo "<br>";
//echo "Jumlah Kamar Rumah:". $rumahSaya->jumlahKamar;
//echo "<br>";
//echo "Jumlah orang Rumah:". $rumahSaya->jumlahOrang;
//echo "<br>";
//echo $rumahTetangga->kunciPintu();

  
?>
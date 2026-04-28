<?php
class Mobil {
    public $Merk;
    public $Warna;

    public function __construct($Merk, $Warna) {
        $this->Merk = $Merk;
        $this->Warna = $Warna;
        echo "Mobil $this->Merk dengan warna $this->Warna telah dibuat.<br>";
    }

    public function jalankan(){
        echo "Mobil $this->Merk sedang berjalan.<br>";
    }

    public function __destruct() {
        echo "Mobil $this->Merk dengan warna $this->Warna telah dihancurkan.<br>";
    }
    
}

$mobil1 = new Mobil("Toyota", "Merah");
$mobil1->jalankan();
?>
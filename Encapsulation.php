<?php
class Mobil{
    public $merk;
    private $kecepatanMaksimum;
    protected $JumlahPintu;

    public function __construct($merk, $kecepatan, $pintu) {
        $this->merk = $merk;
        $this->kecepatanMaksimum = $kecepatan;
        $this->JumlahPintu = $pintu;
    }

    public function getkecepatanMaksimum() {
        return $this->kecepatanMaksimum;
    }

    protected function getJumlahPintu() {
        return $this->JumlahPintu;
    }
}

$mobil1 = new Mobil("Toyota", 180, 4);
echo "Merk mobil: " . $mobil1->merk . "<br>";
echo "Kecepatan maksimum: " . $mobil1->getkecepatanMaksimum() . " km/h<br>";
?>
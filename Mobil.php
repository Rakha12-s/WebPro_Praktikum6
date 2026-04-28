<?php
class Mobil {
    
    public function maju() {
        echo "Mobil bergerak maju.<br>";
    }

    public function berhenti() {
        echo "Mobil berhenti.<br>";
    }

    public function belok($arah) {
        echo "Mobil berbelok ke " . $arah . ".<br>";
    }
}

$myCar = new Mobil();

$myCar->maju();
$myCar->berhenti();
$myCar->belok("kanan");
?>
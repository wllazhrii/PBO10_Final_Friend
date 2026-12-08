<?php
// Eksperimen lanjutan 5: akses property private langsung -> Error.
class Mahasiswa {
    private $nama = "Nawal";
    private $nilai = 85;
    public function getNama() { return $this->nama; }
    public function getNilai() { return $this->nilai; }
}
$objek = new Mahasiswa();
echo "Lewat getter : " . $objek->getNilai() . "<br>";
echo $objek->nilai;   // error

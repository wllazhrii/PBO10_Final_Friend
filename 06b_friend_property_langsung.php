<?php
// Eksperimen lanjutan 6: Dosen membaca $mhs->nilai langsung -> Error.
class Mahasiswa {
    private $nama;
    private $nilai;
    public function __construct($nama, $nilai) {
        $this->nama = $nama;
        $this->nilai = $nilai;
    }
    public function getNama() { return $this->nama; }
    public function getNilai() { return $this->nilai; }
}
class Dosen {
    public function tampilkanNilai(Mahasiswa $mhs) {
        echo "Nama : " . $mhs->getNama();
        echo "<br>";
        echo "Nilai : " . $mhs->nilai;   // error: private
    }
}
$dosen = new Dosen();
$dosen->tampilkanNilai(new Mahasiswa("Nawal", 90));

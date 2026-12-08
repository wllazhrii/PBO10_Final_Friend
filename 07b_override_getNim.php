<?php
// Uji 7a: override getNim() (final) pada MahasiswaReguler -> Fatal error.
class Mahasiswa {
    private $nim;
    public function __construct($nim) { $this->nim = $nim; }
    final public function getNim() { return $this->nim; }
}
class MahasiswaReguler extends Mahasiswa {
    public function getNim() { return "X"; }
}
echo "tidak sampai sini";

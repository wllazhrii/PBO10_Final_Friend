<?php
// Eksperimen lanjutan 3: override final method -> Fatal error.
class Mahasiswa {
    final public function peraturan() {
        echo "Mahasiswa wajib mengikuti ujian.<br>";
    }
}
class MahasiswaAktif extends Mahasiswa {
    public function peraturan() {
        echo "Mahasiswa tidak wajib mengikuti ujian.";
    }
}
echo "tidak sampai sini";

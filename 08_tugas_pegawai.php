<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 4000000;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function jenis() { return "Pegawai"; }
    public function hitungGaji() { return $this->gajiPokok; }
}
class PegawaiTetap extends Pegawai {
    public function jenis() { return "Tetap"; }
    public function hitungGaji() { return $this->gajiPokok + 2000000; }
}
class PegawaiKontrak extends Pegawai {
    public function jenis() { return "Kontrak"; }
    public function hitungGaji() { return $this->gajiPokok; }
}
final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        echo "NIP : " . $pegawai->getNip() . "<br>";
        echo "Nama : " . $pegawai->getNama() . "<br>";
        echo "Jenis : " . $pegawai->jenis() . "<br>";
        echo "Gaji : Rp " . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}
$data = [
    new PegawaiTetap("001122", "Nawal"),
    new PegawaiKontrak("003344", "Azhari"),
    new PegawaiTetap("005566", "Nawel")
];
$laporan = new LaporanPegawai();
foreach ($data as $pegawai) {
    $laporan->tampilkan($pegawai);
}

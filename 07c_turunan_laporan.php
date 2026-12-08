<?php
// Uji 7b: mewariskan LaporanMahasiswa (final class) -> Fatal error.
final class LaporanMahasiswa {
    public function tampilkan() { echo "Laporan"; }
}
class LaporanBaru extends LaporanMahasiswa {}
echo "tidak sampai sini";

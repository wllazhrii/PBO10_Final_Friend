<?php
// Eksperimen lanjutan 2: mewariskan final class -> Fatal error.
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}
class Mobil extends Kendaraan {}
echo "tidak sampai sini";

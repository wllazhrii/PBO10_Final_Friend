<?php
// Eksperimen lanjutan 4: class Sapi ditambahkan, fungsi tampilkan() tidak diubah.
class Hewan {
    final public function bernapas() {
        echo "Hewan membutuhkan oksigen.<br>";
    }
    public function suara() { echo "Suara hewan.<br>"; }
}
class Sapi extends Hewan {
    public function suara() { echo "Moooo!<br>"; }
}
function tampilkan(Hewan $objek) {
    $objek->bernapas();
    $objek->suara();
    echo "<hr>";
}
tampilkan(new Sapi());

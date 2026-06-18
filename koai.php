<?php
session_start();

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
}

class User {
    public $nama;
    public $namaMenu;
    public $ukuran;
    public $kodeVoucher;

    public function __construct($nama, $namaMenu, $ukuran, $voucher) {
        $this->nama = $nama;
        $this->namaMenu = $namaMenu;
        $this->ukuran = $ukuran;
        $this->kodeVoucher = $voucher;
    }

    public function potonganVoucher() {
        switch ($this->kodeVoucher) {
            case "0.1": return $this->kodeVoucher * $this->hitungHarga();
            case "0.2": return $this->kodeVoucher * $this->hitungHarga();
            case "0.3": return $this->kodeVoucher * $this->hitungHarga();
            default: return 0;
        }
    }
    public function getNamaMenu() {
        switch ($this->namaMenu) {
            case "1": return "Americano";
            case "2": return "Latte";
            case "3": return "Matcha";
            case "4": return "Chocolate";
            default: return "";
        }
    }

    public function hargaMenu() {
        switch ($this->namaMenu) {
            case "1": return 12000;
            case "2": return 16000;
            case "3": return 10000;
            case "4": return 10000;
            default: return 0;
        }
    }

    public function setUkuran() {
        switch ($this->ukuran) {
            case "1": return 4000; // Regular
            case "2": return 6000; // Big
            case "3": return 2000; // Small
            default: return 0;
        }
    }
    public function hitungHarga() {
        return $this->hargaMenu() + $this->setUkuran();
    }


    public function hargaTotal() {
        return $this->hitungHarga() - $this->potonganVoucher();
    }

    public function hitungPoin() {
        return floor($this->hargaTotal() / 10000);
    }
}


if (isset($_POST['hasil'])) {

    $finish = new User(
        $_POST['nama'],
        $_POST['menu'],
        $_POST['size'],
        $_POST['focer']
    );

    $_SESSION['riwayat'][] = [
        "tanggal" => date("Y-m-d"),
        "menu" => $finish->getNamaMenu(),
        "harga" => $finish->hargaTotal()
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Coffee System Modern UI</title>

<style>
body{
    font-family: Arial, sans-serif;
    display:flex;
    gap:30px;
    padding:20px;
}

.box{
    width:400px;
    border:1px solid #ccc;
    border-radius:10px;
    padding:20px;
}

input, select{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
}

.riwayat{
    border-bottom:1px solid #ddd;
    padding:10px 0;
}
</style>
</head>
<body>

<div class="box">
    <h2>Coffee System Modern UI</h2>

    <form method="POST">

        <input type="text" name="nama" placeholder="Nama Customer" required>

        <select name="menu">
            <option value="1">Americano</option>
            <option value="2">Latte</option>
            <option value="3">Matcha</option>
            <option value="4">Chocolate</option>
        </select>

        <select name="jenis">
            <option value="1">Kopi</option>
            <option value="2">Non Kopi</option>
        </select>

        <select name="size">
            <option value="1">Regular</option>
            <option value="2">Big</option>
            <option value="3">Small</option>
        </select>

        <select name="focer">
            <option value="0.1">Kopi1</option>
            <option value="0.2">Kopi2</option>
            <option value="0.3">Kopi3</option>
        </select>


        <button type="submit" name="hasil">Order Now</button>

    </form>
</div>

<div class="box">

    <h2>Order Detail</h2>

    <?php if ($finish): ?>
        Nama : <?= $finish->nama ?><br><br>

        Menu : <?= $finish->getNamaMenu() ?><br><br>

        Harga Awal :
        Rp <?= $finish->hitungHarga() ?><br><br>

        Voucher :
        <?= $finish->potonganVoucher()  ?><br><br>

        Total Bayar :
        Rp <?= $finish->hargaTotal() ?><br><br>

        Poin :
        <?= $finish->hitungPoin() ?>
    <?php else: ?>
        Belum ada pesanan.
    <?php endif; ?>

    <hr>

    <h2>Order Summary</h2>

    <?php if (!empty($_SESSION['riwayat'])): ?>

        <?php foreach ($_SESSION['riwayat'] as $item): ?>
            <div class="riwayat">
                Tanggal : <?= $item['tanggal'] ?><br>
                Menu : <?= $item['menu'] ?><br>
                Harga : Rp <?= $item['harga']?>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        Belum ada transaksi.
    <?php endif; ?>

</div>

</body>
</html>
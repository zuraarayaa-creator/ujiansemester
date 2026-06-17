<?php
date_default_timezone_set('Asia/Jakarta');

$orderSummary = "";


session_start();

if (!isset($_SESSION['list_riwayat'])) {
    $_SESSION['list_riwayat'] = [];
}

if (isset($_GET['hapus']) && $_GET['hapus'] == 'all') {
    $_SESSION['list_riwayat'] = [];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $jumlah = intval($_POST['jumlah']); 

    if ($jenis == "kopi") {
        $menu = $_POST['menu_kopi']; 
        $ukuran = $_POST['ukuran'];
        $hargaMenu = [
            "Espresso" => 15000,
            "Cappuccino" => 20000,
            "Latte" => 25000
        ];
        $pesanan = new kopi($nama, $menu, $hargaMenu[$menu], $ukuran);
        

        $harga = $pesanan->harga * $jumlah; 
    } else {
        $menu = $_POST['menu_nonkopi']; 
        $rasa = $_POST['rasa'];
        $hargaMenu = [
            "Matcha" => 10000,
            "Jus Jeruk" => 12000
        ];
        $pesanan = new Nonkopi($menu, $hargaMenu[$menu], $rasa, $nama);
        $pesanan->gula($rasa);
        
        
        $harga = $pesanan->tambahpesanan($pesanan, $jumlah); 
    }

    $point = floor($harga / 1000);
    $voucher = ($point >= 20) ? "Dapat Voucher" : "Tidak Ada Voucher";

    $orderSummary = "
    <table border='1' cellpadding='10'>
    <tr><th colspan='2'>Detail Pesanan</th></tr>
    <tr><td>Nama</td><td>$nama</td></tr>
    <tr><td>Menu</td><td>$menu (" . ($jenis == 'kopi' ? $ukuran : $rasa) . ")</td></tr>
    <tr><td>Jumlah Beli</td><td>$jumlah Pcs</td></tr>
    <tr><td>Total Harga</td><td>Rp " . number_format($harga,0,',','.') . "</td></tr>
    <tr><td>Point</td><td>$point</td></tr>
    <tr><td>Voucher</td><td>$voucher</td></tr>
    <tr><td>Waktu</td><td>" . date('d-m-Y H:i:s') . "</td></tr>
    </table>";


    $_SESSION['list_riwayat'][] = $orderSummary;
    
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

class User {
    public $nama;
    public $pointMember;

    public function __construct($nama, $pointMember) {
        $this->nama = $nama;
        $this->pointMember = $pointMember;
    }
    public function memberdata(){
        return "Nama: " . $this->nama . "<br>" .
               "Point Member: " . $this->pointMember . "<br>";
    }
}

class menu {
    public $namaMenu;
    public $harga;

    public function __construct($namaMenu, $harga) {
        $this->namaMenu = $namaMenu;
        $this->harga = $harga;
    }
}

class kopi extends menu {
    public $ukuran;
    public $nama;

    public function __construct($nama,$namaMenu, $harga, $ukuran) {
        parent::__construct($namaMenu, $harga);
        switch ($ukuran) {
            case "Small": $this->harga += 0; break;
            case "Medium": $this->harga += 7000; break;
            case "Large": $this->harga += 10000; break;
        }
        $this->nama = $nama;
        $this->ukuran = $ukuran;
    }

    public function daftarmenu1(){
        $menu1 = new kopi("User","Espresso",15000,"Small");
        $menu2 = new kopi("User","Cappuccino",20000,"Small");
        $menu3 = new kopi("User","Latte",25000,"Small");
        return [$menu1,$menu2,$menu3];
    }

    public function pesankopi(){
        return $this->nama ." anda telah memesan kopi " . $this->namaMenu . 
               " dengan ukuran " . $this->ukuran . " seharga Rp" . $this->harga ;
    }
}

class Nonkopi extends menu {
    public $Rasa;
    public $nama;

    public function __construct($namaMenu, $harga, $Rasa, $nama ) {
        parent::__construct($namaMenu, $harga);
        $this->Rasa = $Rasa;
        $this->nama = $nama;
    }

    public function gula($Rasa) {
        switch ($Rasa) {
            case "Sugar": $this->harga += 0; break;
            case "Less Sugar": $this->harga += 2000; break;
            case "No Sugar": $this->harga += 0; break;
        }
        return $this->harga;
    }

    public function daftarmenu2() {
        $menu4 = new Nonkopi("Matcha",10000,"Sugar","User");
        $menu5 = new Nonkopi("Jus Jeruk",12000,"Sugar","User");
        return [$menu4,$menu5];
    }

    public function totalharga($tambahan) {
        $total = $this->harga + $tambahan;
        return "Total harga: Rp" . $total;
    }

    public function Voucher($kodeVoucher, $diskon) {
        if ($kodeVoucher >= 100) {
            return "Anda mendapatkan voucher diskon 10%";
        } else {
            return "Maaf, Anda belum mendapatkan voucher diskon";
        }
    }

    public function tambahpesanan($menu, $jumlahpesanan) {
        return $menu->harga * $jumlahpesanan;
    }

    public function hitungtotal($harga, $diskon) {
        return $harga - ($harga * $diskon / 100);
    }

    public function gunakanVoucher($diskon) {
        if ($diskon >= 10) {
            return "Voucher berhasil digunakan. Anda mendapatkan diskon 10%";
        } else {
            return "Maaf, voucher tidak valid atau sudah digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Coffee System Modern UI</title>
    <style>
        body { font-family: Arial, sans-serif; background:#fff; color:#000; margin:0; padding: 20px; }
        h1, h2 { text-align:center; padding:15px; }
        form { width:300px; margin:20px auto; padding:15px; border:1px solid #000; }
        label { font-weight:bold; }
        input, select, button { width:100%; padding:6px; margin:6px 0; font-family: Arial; box-sizing: border-box; }
        button { background:#000; color:#fff; border:none; cursor:pointer; }
        button:hover { background:#444; }
        
        .wrapper-riwayat {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
      
        .canter-btn { text-align: center; margin: 15px 0; }
        .btn-hapus { background: #dc3545; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 3px; font-size: 14px; }
        .btn-hapus:hover { background: #a71d2a; }
        
        .wrapper-riwayat table { border-collapse:collapse; margin: 0; }
        .wrapper-riwayat th, .wrapper-riwayat td { border:1px solid #000; padding:8px; }
        .wrapper-riwayat th { background:#000; color:#fff; }
    </style>
</head>
<body>
    <h1>Coffee System Modern UI</h1>
    <form method="POST">
        <label>Nama Customer:</label>
        <input type="text" name="nama" required>

        <label>Pilih Jenis:</label>
        <select name="jenis" required onchange="toggleOptions(this.value)">
            <option value="">-- Pilih --</option>
            <option value="kopi">Kopi</option>
            <option value="nonkopi">Non-Kopi</option>
        </select>

        <div id="kopiOptions" style="display:none;">
            <label>Pilih Menu Kopi:</label>
            <select name="menu_kopi">
                <option value="Espresso">Espresso</option>
                <option value="Cappuccino">Cappuccino</option>
                <option value="Latte">Latte</option>
            </select>
            <label>Ukuran:</label>
            <select name="ukuran">
                <option value="Small">Small</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large</option>
            </select>
        </div>

        <div id="nonkopiOptions" style="display:none;">
            <label>Pilih Menu Non-Kopi:</label>
            <select name="menu_nonkopi">
                <option value="Matcha">Matcha</option>
                <option value="Jus Jeruk">Jus Jeruk</option>
            </select>
            <label>Rasa:</label>
            <select name="rasa">
                <option value="Sugar">Sugar</option>
                <option value="Less Sugar">Less Sugar</option>
                <option value="No Sugar">No Sugar</option>
            </select>
        </div>

        <label>Jumlah Beli:</label>
        <input type="number" name="jumlah" value="1" min="1" required>

        <button type="submit">Pesan</button>
    </form>

    <hr>

    <?php if (!empty($_SESSION['list_riwayat'])): ?>
        <h2>Riwayat Semua Pesanan</h2>
        
        <div class="canter-btn">
            <a href="?hapus=all" class="btn-hapus" onclick="return confirm('Hapus semua riwayat pesanan?');">Hapus Riwayat</a>
        </div>

        <div class="wrapper-riwayat">
            <?php foreach ($_SESSION['list_riwayat'] as $tabelRiwayat): ?>
                <div>
                    <?= $tabelRiwayat ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <script>
        function toggleOptions(value){
            document.getElementById('kopiOptions').style.display = (value=="kopi") ? "block" : "none";
            document.getElementById('nonkopiOptions').style.display = (value=="nonkopi") ? "block" : "none";
        }
    </script>
</body>
</html>
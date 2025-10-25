<?php
// Inisialisasi variabel awal
$nama = "ellysa zulfa qonita";
$email = "qonitaellysa5@gmail.com";
$nomor = "085717114247";
$jenis = ["Hp", "Laptop"];
$keluhan = "";
$alamat = "";

$namaErr = $emailErr = $nomorErr = $jenisErr = $keluhanErr = $alamatErr = "";
$isValid = true;

$allowedDevices = ['Hp', 'Laptop'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi nama
    $nama = trim($_POST["nama"]);
    if (empty($nama)) {
        $namaErr = "Nama wajib diisi";
        $isValid = false;
    }

    // Validasi email
    $email = trim($_POST["email"]);
    if (empty($email)) {
        $emailErr = "Email wajib diisi";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Format email tidak valid";
        $isValid = false;
    }

    // Validasi nomor telepon
    $nomor = trim($_POST["nomor"]);
    if (empty($nomor)) {
        $nomorErr = "Nomor telepon wajib diisi";
        $isValid = false;
    } elseif (!ctype_digit($nomor)) {
        $nomorErr = "Nomor telepon hanya boleh angka";
        $isValid = false;
    }

    // Validasi jenis perangkat (checkbox array)
    $jenis = isset($_POST['jenis']) ? $_POST['jenis'] : [];
    if (empty($jenis)) {
        $jenisErr = "Pilih minimal satu jenis perangkat";
        $isValid = false;
    } else {
        // Filter device valid saja
        $jenis = array_intersect($jenis, $allowedDevices);
        if (count($jenis) == 0) {
            $jenisErr = "Jenis perangkat tidak valid";
            $isValid = false;
        }
    }

    // Validasi keluhan
    $keluhan = trim($_POST["keluhan"]);
    if (empty($keluhan)) {
        $keluhanErr = "Keluhan wajib diisi";
        $isValid = false;
    }

    // Validasi alamat
    $alamat = trim($_POST["alamat"]);
    if (empty($alamat)) {
        $alamatErr = "Alamat wajib diisi";
        $isValid = false;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Form Pemesanan Teknisi - TechFix</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<div class="container">
    <h2>Form Pemesanan Teknisi</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" />
            <span class="error"><?php echo $namaErr ? "* $namaErr" : ""; ?></span>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" />
            <span class="error"><?php echo $emailErr ? "* $emailErr" : ""; ?></span>
        </div>

        <div class="form-group">
            <label for="nomor">Nomor Telepon:</label>
            <input type="text" id="nomor" name="nomor" value="<?php echo htmlspecialchars($nomor); ?>" />
            <span class="error"><?php echo $nomorErr ? "* $nomorErr" : ""; ?></span>
        </div>

        <div class="form-group">
            <label>Jenis Perangkat:</label><br />
            <input type="checkbox" name="jenis[]" value="Hp" <?php echo (is_array($jenis) && in_array("Hp", $jenis)) ? "checked" : ""; ?>> Hp<br />
            <input type="checkbox" name="jenis[]" value="Laptop" <?php echo (is_array($jenis) && in_array("Laptop", $jenis)) ? "checked" : ""; ?>> Laptop<br />
            <span class="error"><?php echo $jenisErr ? "* $jenisErr" : ""; ?></span>
        </div>

        <div class="form-group">
            <label for="keluhan">Keluhan:</label>
            <textarea id="keluhan" name="keluhan"><?php echo htmlspecialchars($keluhan); ?></textarea>
            <span class="error"><?php echo $keluhanErr ? "* $keluhanErr" : ""; ?></span>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Servis:</label>
            <textarea id="alamat" name="alamat"><?php echo htmlspecialchars($alamat); ?></textarea>
            <span class="error"><?php echo $alamatErr ? "* $alamatErr" : ""; ?></span>
        </div>

        <div class="button-container">
            <button type="submit">Pesan Teknisi</button>
        </div>
    </form>
</div>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST" && $isValid): ?>
<div class="container">
    <h3>Data Pemesanan:</h3>
    <table>
        <thead>
            <tr>
                <th>Nama</th><th>Email</th><th>Nomor Telepon</th><th>Jenis Perangkat</th><th>Keluhan</th><th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo htmlspecialchars($nama); ?></td>
                <td><?php echo htmlspecialchars($email); ?></td>
                <td><?php echo htmlspecialchars($nomor); ?></td>
                <td><?php echo htmlspecialchars(implode(', ', $jenis)); ?></td>
                <td><?php echo htmlspecialchars($keluhan); ?></td>
                <td><?php echo htmlspecialchars($alamat); ?></td>
            </tr>
        </tbody>
    </table>
</div>
<?php endif; ?>
</body>
</html>

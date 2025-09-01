<?php
$hasil = "";
$rumus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bangun = $_POST['bangun'];

    switch ($bangun) {
        case "lingkaran":
            $r = floatval($_POST['jari']);
            $hasil = 2 * 3.14 * $r;
            $rumus = "Keliling = 2 × π × r = 2 × 3.14 × $r = $hasil";
            break;

        case "persegipanjang":
            $p = floatval($_POST['panjang']);
            $l = floatval($_POST['lebar']);
            $hasil = 2 * ($p + $l);
            $rumus = "Keliling = 2 × (p + l) = 2 × ($p + $l) = $hasil";
            break;

        case "segitiga":
            $a = floatval($_POST['alas']);
            $t = floatval($_POST['tinggi']);
            $sisiMiring = sqrt(pow($a/2, 2) + pow($t, 2));
            $hasil = $a + 2 * $sisiMiring;
            $rumus = "Keliling ≈ alas + 2 × sisi miring  
                      = $a + 2 × $sisiMiring ≈ $hasil";
            break;

        case "trapesium":
            $sa = floatval($_POST['atas']);
            $sb = floatval($_POST['bawah']);
            $t = floatval($_POST['tinggi']);
            $sisiMiring = sqrt(pow(($sb - $sa)/2, 2) + pow($t, 2));
            $hasil = $sa + $sb + 2 * $sisiMiring;
            $rumus = "Keliling ≈ sisi atas + sisi bawah + 2 × sisi miring  
                      = $sa + $sb + 2 × $sisiMiring ≈ $hasil";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Bangun Datar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Kalkulator Keliling Bangun Datar</h2>
    <form method="POST" action="">
        <label for="bangun">Pilih Bangun Datar:</label>
        <select name="bangun" id="bangun" onchange="this.form.submit()">
            <option value="">-- Pilih --</option>
            <option value="lingkaran" <?= isset($_POST['bangun']) && $_POST['bangun']=='lingkaran'?'selected':''; ?>>Lingkaran</option>
            <option value="persegipanjang" <?= isset($_POST['bangun']) && $_POST['bangun']=='persegipanjang'?'selected':''; ?>>Persegi Panjang</option>
            <option value="segitiga" <?= isset($_POST['bangun']) && $_POST['bangun']=='segitiga'?'selected':''; ?>>Segitiga Sama Kaki</option>
            <option value="trapesium" <?= isset($_POST['bangun']) && $_POST['bangun']=='trapesium'?'selected':''; ?>>Trapesium Sama Kaki</option>
        </select>

        <?php if(isset($_POST['bangun'])): ?>
            <div class="inputs">
                <?php if($_POST['bangun'] == "lingkaran"): ?>
                    <input type="text" name="jari" placeholder="Masukkan Jari-jari" required>
                <?php elseif($_POST['bangun'] == "persegipanjang"): ?>
                    <input type="text" name="panjang" placeholder="Masukkan Panjang" required>
                    <input type="text" name="lebar" placeholder="Masukkan Lebar" required>
                <?php elseif($_POST['bangun'] == "segitiga"): ?>
                    <input type="text" name="alas" placeholder="Masukkan Alas" required>
                    <input type="text" name="tinggi" placeholder="Masukkan Tinggi" required>
                <?php elseif($_POST['bangun'] == "trapesium"): ?>
                    <input type="text" name="atas" placeholder="Masukkan Sisi Atas" required>
                    <input type="text" name="bawah" placeholder="Masukkan Sisi Bawah" required>
                    <input type="text" name="tinggi" placeholder="Masukkan Tinggi" required>
                <?php endif; ?>
                <button type="submit">Hitung</button>
            </div>
        <?php endif; ?>
    </form>

    <?php if($hasil != ""): ?>
        <div class="result">
            <h3>Hasil Perhitungan</h3>
            <p><?= nl2br($rumus) ?></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

<?php
session_start();

// Başlangıç bakiyesi
if (!isset($_SESSION["bakiye"])) {
    $_SESSION["bakiye"] = 15000;
}

if (!isset($_SESSION["kumbara"])) {
    $_SESSION["kumbara"] = 0;
}

$mesaj = "";
$mesaj_tipi = "";

// Sabit döviz kurları
$kur = [
    "TL" => 1,
    "USD" => 32,
    "EUR" => 35
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tutar = floatval($_POST["tutar"]);
    $para = $_POST["para"];
    $kategori = $_POST["kategori"];

    if ($tutar <= 0) {
        $mesaj = "Tutar sıfır veya negatif olamaz!";
        $mesaj_tipi = "danger";
    } else {

        // TL'ye çevir
        $tutar_tl = $tutar * $kur[$para];

        if ($kategori == "harca") {

            if ($tutar_tl > $_SESSION["bakiye"]) {
                $mesaj = "Yetersiz bakiye!";
                $mesaj_tipi = "danger";
            } else {
                $_SESSION["bakiye"] -= $tutar_tl;
                $mesaj = "Harcama başarılı! $tutar_tl TL düşüldü.";
                $mesaj_tipi = "success";
            }

        } elseif ($kategori == "kumbara") {

            if ($tutar_tl > $_SESSION["bakiye"]) {
                $mesaj = "Yetersiz bakiye!";
                $mesaj_tipi = "danger";
            } else {

                $_SESSION["bakiye"] -= $tutar_tl;

                $bonus = $tutar_tl * 0.015;
                $toplam = $tutar_tl + $bonus;

                $_SESSION["kumbara"] += $toplam;

                $mesaj = "Kumbaraya $tutar_tl TL aktarıldı. %1.5 bonus: $bonus TL";
                $mesaj_tipi = "info";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Dijital Cüzdan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">

<div class="card-header bg-dark text-white d-flex justify-content-between">
    <div>
        <h5>Toplam Bakiye</h5>
        <h2><?= number_format($_SESSION["bakiye"],2) ?> ₺</h2>
    </div>
    <div>
        <h5>Kumbara</h5>
        <h2><?= number_format($_SESSION["kumbara"],2) ?> ₺</h2>
    </div>
</div>

<div class="card-body">

<?php if($mesaj != ""): ?>
<div class="alert alert-<?= $mesaj_tipi ?>">
    <?= $mesaj ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>İşlem Tutarı</label>
<input type="number" step="0.01" name="tutar" class="form-control" required>
</div>

<div class="mb-3">
<label>Para Birimi</label>
<select name="para" class="form-select">
    <option value="TL">TL</option>
    <option value="USD">USD</option>
    <option value="EUR">EUR</option>
</select>
</div>

<div class="mb-3">
<label>İşlem Kategorisi</label>
<select name="kategori" class="form-select">
    <option value="harca">Harcama (Bakiyeden düş)</option>
    <option value="kumbara">Kumbaraya Aktarım</option>
</select>
</div>

<button class="btn btn-primary w-100">İşlemi Gerçekleştir</button>

</form>

</div>
</div>
</div>

</body>
</html>
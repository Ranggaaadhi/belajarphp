<?php
// Inisialisasi variabel
$nim = $nama = $matkul = "";
$nilai1 = $nilai2 = $nilai3 = $hadir = 0;
$rata = $akhir = 0;
$status = "";
$grade = "";
$total_pertemuan = 14; // bisa diubah sesuai kebutuhan

// Proses saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["nim"])) {
    $nim = htmlspecialchars($_GET["nim"]);
    $nama = htmlspecialchars($_GET["nama"]);
    $matkul = htmlspecialchars($_GET["matkul"]);

    // Validasi agar nilai tidak lebih dari 100
    $nilai1 = min(100, max(0, (int) $_GET["nilai1"]));
    $nilai2 = min(100, max(0, (int) $_GET["nilai2"]));
    $nilai3 = min(100, max(0, (int) $_GET["nilai3"]));
    $hadir = min($total_pertemuan, max(0, (int) $_GET["hadir"])); // max = total pertemuan

    // Hitung rata-rata nilai akademik (tanpa kehadiran)
    $rata = ($nilai1 + $nilai2 + $nilai3) / 3;

    // Hitung persentase kehadiran (dalam skala 0–100)
    $persenHadir = ($hadir / $total_pertemuan) * 100;

    // Hitung nilai akhir berdasarkan bobot
    // Kehadiran 10%, Tugas 20%, UTS 35%, UAS 35%
    $akhir = ($persenHadir * 0.10) + ($nilai1 * 0.20) + ($nilai2 * 0.35) + ($nilai3 * 0.35);

    // Tentukan status
    $status = ($akhir >= 70) ? "Lulus ✅" : "Tidak Lulus ❌";

    // Tentukan grade
    if ($akhir >= 85) {
        $grade = "A";
    } elseif ($akhir >= 75) {
        $grade = "B";
    } elseif ($akhir >= 65) {
        $grade = "C";
    } elseif ($akhir >= 55) {
        $grade = "D";
    } else {
        $grade = "E";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Nilai Mahasiswa Elektromedis </title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background-color: #f4f6f9;
        }
        form, .result {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 360px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin: 0 auto;
        }
        label {
            font-weight: bold;
        }
        input, select, button {
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .grade {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        .back-btn {
            background: #28a745;
        }
        .back-btn:hover {
            background: #1e7e34;
        }
    </style>
</head>
<body>
    <h2 align="center">Form Input Nilai Mahasiswa Elektromedis (GET)</h2>

    <?php if (!isset($_GET["nim"])): ?>
        <!-- FORM INPUT -->
        <form method="GET" action="">
            <label>NIM Mahasiswa:</label>
            <input type="text" name="nim" placeholder="Masukkan NIM" required>

            <label>Nama Mahasiswa:</label>
            <input type="text" name="nama" placeholder="Masukkan Nama" required>

            <label>Mata Kuliah:</label>
            <select name="matkul" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <option value="Anatomi dan Fisiologi">Anatomi dan Fisiologi</option>
                <option value="Elektronika Dasar">Elektronika Dasar</option>
                <option value="Instrumen Medik">Instrumen Medik</option>
                <option value="Fisik Medis">Fisik Medis</option>
                <option value="Pemeliharaan Alat Elektromedis">Pemeliharaan Alat Elektromedis</option>
                <option value="Sistem Radiologi">Sistem Radiologi</option>
                <option value="Teknik Terapi dan Rehabilitasi">Teknik Terapi dan Rehabilitasi</option>
            </select>

            <label>Jumlah Kehadiran (<?= $total_pertemuan ?>):</label>
            <input type="number" name="hadir" min="0" max="14" required>

            <label>Nilai Tugas :</label>
            <input type="number" name="nilai1" min="0" max="100" required>

            <label>Nilai UTS :</label>
            <input type="number" name="nilai2" min="0" max="100" required>

            <label>Nilai UAS :</label>
            <input type="number" name="nilai3" min="0" max="100" required>

            <button type="submit">Kirim Nilai</button>
        </form>

    <?php else: ?>
        <!-- HASIL PERHITUNGAN -->
        <div class="result">
            <h3>Hasil Perhitungan Nilai</h3>
            <p><strong>NIM:</strong> <?= $nim ?></p>
            <p><strong>Nama:</strong> <?= $nama ?></p>
            <p><strong>Mata Kuliah:</strong> <?= $matkul ?></p>
            <p><strong>Kehadiran:</strong> <?= $hadir ?>/<?= $total_pertemuan ?> (<?= number_format($persenHadir, 1) ?>%)</p>
            <p><strong>Nilai Tugas:</strong> <?= $nilai1 ?></p>
            <p><strong>Nilai UTS:</strong> <?= $nilai2 ?></p>
            <p><strong>Nilai UAS:</strong> <?= $nilai3 ?></p>
            <hr>
            <p><strong>Nilai Akhir :</strong> <?= number_format($akhir, 2) ?></p>
            <p><strong>Grade:</strong> <span class="grade"><?= $grade ?></span></p>
            <p><strong>Status:</strong> <?= $status ?></p>

            <form action="" method="get">
                <button type="submit" class="back-btn">← Kembali ke Form</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>

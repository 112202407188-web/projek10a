<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penyisipan PHP pada HTML</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .container {
            margin: 20px;
        }
        .title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .output {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="title">
        Kapal Asing, silahkan identifikasikan diri Anda!
    </div>

    <?php
        // Inisialisasi variabel nama
        $namaDepan = "Bejo";
        $namaTengah = "Noto";
        $namaBelakang = "Negoro";

        // Gabungan nama
        $namaLengkap = "$namaDepan $namaTengah $namaBelakang";
    ?>

    <div class="output">
        <b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>
        Saya <?= $namaLengkap ?>, kapten kapal.
    </div>

    <div class="output">
        <b>Output Tambahan:</b><br>
        <?= $namaLengkap ?><br>
        Saya <?= $namaLengkap ?>
    </div>

</div>

</body>
</html>

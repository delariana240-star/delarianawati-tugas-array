<?php
// File: teman.php
// Simpan di folder htdocs (xampp) atau www (laragon) lalu buka http://localhost/namafolder/teman.php
$teman = [
    ["nama" => "Dela Riana", "umur" => 17, "hobi" => "Membaca"],
    ["nama" => "Rani",      "umur" => 18, "hobi" => "Bernyanyi"],
    ["nama" => "Fajar",     "umur" => 17, "hobi" => "Bermain bola"],
    ["nama" => "Nina",      "umur" => 19, "hobi" => "Menulis"],
    ["nama" => "Rizky",     "umur" => 18, "hobi" => "Bermain game"]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Teman</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f7fafc;
            margin: 30px;
            color: #222;
        }
        h1 { color: #2c3e50; }
        table {
            border-collapse: collapse;
            width: 80%;
            max-width: 800px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        th, td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        th {
            background: #3182ce;
            color: #fff;
            font-weight: 600;
        }
        tr:nth-child(even) td { background: #f8fafc; }
        .center { margin: 0 auto; }
        caption {
            caption-side: top;
            padding: 12px;
            font-weight: 600;
            color: #1a202c;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>Daftar 5 Teman</h1>

    <table class="center" aria-describedby="keterangan">
        <caption id="keterangan">Informasi teman: nama, umur, dan hobi</caption>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Hobi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teman as $index => $t): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($t['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($t['umur'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($t['hobi'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

<?php
function luasLingkaran(float $r): float {
    return pi() * $r * $r;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $r = (float) $_POST["r"];
    $luas = luasLingkaran($r);
} else {
    $r = $luas = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Luas Lingkaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff9966, #ff5e62);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 25px 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 320px;
            animation: fadeIn 0.5s ease-in-out;
        }
        h1 {
            margin-bottom: 20px;
            color: #ff5e62;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: #ff5e62;
        }
        button {
            background: #ff5e62;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #e14a4e;
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #ff5e62;
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Luas Lingkaran</h1>
        <form method="post">
            <input type="number" name="r" placeholder="Masukkan Jari-jari" step="0.01" value="<?= $r ?? '' ?>" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($luas !== null): ?>
            <div class="result">
                Jari-jari: <?= $r ?><br>
                Luas Lingkaran: <?= number_format($luas, 2) ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

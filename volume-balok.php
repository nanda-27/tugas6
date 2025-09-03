<?php
function volumeBalok(float $p, float $l, float $t): float {
    return $p * $l * $t;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $p = (float) $_POST["p"];
    $l = (float) $_POST["l"];
    $t = (float) $_POST["t"];
    $volume = volumeBalok($p, $l, $t);
} else {
    $p = $l = $t = $volume = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Volume Balok</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #d4fc79, #96e6a1); /* hijau lemon segar */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 340px;
            text-align: center;
            animation: fadeIn 0.6s ease-in-out;
        }
        h1 {
            color: #2e7d32;
            margin-bottom: 15px;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 8px 0;
            border: 2px solid #d6f5d6;
            border-radius: 12px;
            font-size: 16px;
            text-align: center;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus {
            border-color: #66bb6a;
            transform: scale(1.03);
        }
        button {
            background: #66bb6a;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        button:hover {
            background: #4caf50;
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            background: #e8f5e9;
            padding: 15px;
            border-radius: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #2e7d32;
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
        <h1>Volume Balok</h1>
        <form method="post">
            <input type="number" name="p" placeholder="Masukkan Panjang" step="0.01" value="<?= $p ?? '' ?>" required><br>
            <input type="number" name="l" placeholder="Masukkan Lebar" step="0.01" value="<?= $l ?? '' ?>" required><br>
            <input type="number" name="t" placeholder="Masukkan Tinggi" step="0.01" value="<?= $t ?? '' ?>" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($volume !== null): ?>
            <div class="result">
                Panjang: <?= $p ?><br>
                Lebar: <?= $l ?><br>
                Tinggi: <?= $t ?><br>
                📦 Volume Balok = <?= $volume ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
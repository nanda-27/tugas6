<?php
function kelilingPersegiPanjang(float $p, float $l): float {
    return 2 * ($p + $l);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $p = (float) $_POST["p"];
    $l = (float) $_POST["l"];
    $keliling = kelilingPersegiPanjang($p, $l);
} else {
    $p = $l = $keliling = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Keliling Persegi Panjang</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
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
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            text-align: center;
            width: 340px;
            animation: fadeIn 0.6s ease-in-out;
        }
        h1 {
            margin-bottom: 15px;
            color: #9b59b6;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 8px 0;
            border: 2px solid #f8d7f3;
            border-radius: 15px;
            font-size: 16px;
            text-align: center;
            outline: none;
            transition: border-color 0.3s, transform 0.2s;
        }
        input:focus {
            border-color: #d980fa;
            transform: scale(1.03);
        }
        button {
            background: #d980fa;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 15px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            margin-top: 10px;
        }
        button:hover {
            background: #be6ef0;
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #9b59b6;
            background: #f8e6ff;
            padding: 10px;
            border-radius: 15px;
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
        <h1>Keliling Persegi Panjang</h1>
        <form method="post">
            <input type="number" name="p" placeholder="Masukkan Panjang" step="0.01" value="<?= $p ?? '' ?>" required><br>
            <input type="number" name="l" placeholder="Masukkan Lebar" step="0.01" value="<?= $l ?? '' ?>" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($keliling !== null): ?>
            <div class="result">
                Panjang: <?= $p ?><br>
                Lebar: <?= $l ?><br>
                Keliling Persegi Panjang: <?= $keliling ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

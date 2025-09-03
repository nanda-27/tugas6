<?php
function kelilingPersegi(float $s): float {
    return 4 * $s;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $s = (float) $_POST["s"];
    $keliling = kelilingPersegi($s);
} else {
    $s = $keliling = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Keliling Persegi</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #fceabb, #f8b500);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff7f0;
            padding: 25px 30px;
            border-radius: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 320px;
            animation: fadeIn 0.5s ease-in-out;
        }
        h1 {
            margin-bottom: 15px;
            color: #ff7f50;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #ffe0b3;
            border-radius: 15px;
            font-size: 16px;
            outline: none;
            background-color: #fffaf0;
            text-align: center;
            transition: border-color 0.3s, transform 0.2s;
        }
        input:focus {
            border-color: #ffb347;
            transform: scale(1.03);
        }
        button {
            background: #ffb347;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 15px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }
        button:hover {
            background: #ffa500;
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #ff7f50;
            background: #fff0e6;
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
        <h1>Keliling Persegi</h1>
        <form method="post">
            <input type="number" name="s" placeholder="Masukkan Panjang Sisi" step="0.01" value="<?= $s ?? '' ?>" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($keliling !== null): ?>
            <div class="result">
                Panjang Sisi: <?= $s ?><br>
                Keliling Persegi: <?= $keliling ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

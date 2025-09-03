<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alas = (float) $_POST["alas"];
    $tinggi = (float) $_POST["tinggi"];
    $luas = 0.5 * $alas * $tinggi;
} else {
    $alas = $tinggi = $luas = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Luas Segitiga</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to right, #6a11cb, #2575fc);
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 320px;
            animation: fadeIn 0.6s ease-in-out;
        }
        h1 {
            color: #2575fc;
            margin-bottom: 20px;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        input:focus {
            border-color: #2575fc;
        }
        button {
            background: #2575fc;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #1a5ed9;
        }
        .result {
            font-weight: bold;
            color: #6a11cb;
            font-size: 20px;
            margin-top: 15px;
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Luas Segitiga</h1>
        <form method="post">
            <input type="number" name="alas" placeholder="Masukkan Alas" step="0.01" value="<?= $alas ?? '' ?>" required><br>
            <input type="number" name="tinggi" placeholder="Masukkan Tinggi" step="0.01" value="<?= $tinggi ?? '' ?>" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($luas !== null): ?>
            <div class="result">
                Alas: <?= $alas ?><br>
                Tinggi: <?= $tinggi ?><br>
                Luas Segitiga: <?= $luas ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

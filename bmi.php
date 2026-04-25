<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mendapatkan input berat badan dan tinggi badan
    $berat = $_POST['berat'];
    $tinggi = $_POST['tinggi'] / 100; // Convert tinggi ke meter

    // Menghitung BMI
    $bmi = $berat / ($tinggi * $tinggi);

    // Menentukan status BMI
    if ($bmi < 18.5) {
        $status = "Kurus";
        $sticker = "kurus.jpg"; // Ganti dengan stiker kurus
    } elseif ($bmi >= 18.5 && $bmi < 24.9) {
        $status = "Normal";
        $sticker = "normal.jpg"; // Ganti dengan stiker normal
    } elseif ($bmi >= 24.9 && $bmi < 29.9) {
        $status = "Gemuk";
        $sticker = "gemuk.jpg"; // Ganti dengan stiker gemuk
    } elseif ($bmi >= 29.9 && $bmi < 34.9) {
        $status = "Obesitas";
        $sticker = "obesistas.jpg"; // Ganti dengan stiker obesitas
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil BMI - Kalkulator Sehat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Animasi hasil */
        .result {
            display: block;
            font-size: 20px;
            margin-top: 20px;
            padding: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            position: relative;
            animation: fadeIn 2s ease-in-out;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            transition: transform 0.3s ease;
            position: relative;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result p {
            color: white;
            margin: 15px 0;
            font-size: 18px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .result p strong {
            font-weight: 600;
        }

        .bmi-value {
            font-size: 32px !important;
            font-weight: bold;
            text-align: center;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 10px;
            margin: 20px 0 !important;
        }

        /* Back button styling */
        .back-btn {
            text-decoration: none;
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50px;
            font-weight: bold;
            text-align: center;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .back-btn:active {
            transform: translateY(0);
        }

        /* Stiker animasi */
        .sticker {
            position: absolute;
            top: -30px;
            right: -20px;
            width: 90px;
            height: 90px;
            animation: bounceIn 2s ease-in-out;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
            border-radius: 50%;
            background: white;
            padding: 5px;
        }

        /* Animasi stiker */
        @keyframes bounceIn {
            0% {
                transform: scale(0) rotate(-180deg);
                opacity: 0;
            }
            50% {
                transform: scale(1.2) rotate(10deg);
            }
            70% {
                transform: scale(0.9) rotate(-5deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        /* Efek partikel */
        .result::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.5;
            }
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        /* Status icon */
        .status-icon {
            font-size: 50px;
            text-align: center;
            margin: 10px 0;
        }

        /* Responsive design */
        @media (max-width: 480px) {
            .container {
                padding: 25px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .sticker {
                width: 70px;
                height: 70px;
                top: -20px;
                right: -15px;
            }
            
            .bmi-value {
                font-size: 28px !important;
            }
        }

        /* Efek loading untuk tombol */
        .back-btn {
            position: relative;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>✨ Hasil Perhitungan BMI ✨</h2>

    <div class="result">
        <div class="status-icon">
            <?php 
            if ($status == "Kurus") echo "🍎";
            elseif ($status == "Normal") echo "💪";
            elseif ($status == "Gemuk") echo "🍕";
            else echo "⚠️";
            ?>
        </div>
        <p class="bmi-value"><strong>📊 BMI Anda:</strong> <?php echo number_format($bmi, 2); ?></p>
        <p><strong>🏷️ Status:</strong> <?php echo $status; ?></p>

        <!-- Stiker animasi berdasarkan status BMI -->
        <img src="<?php echo $sticker; ?>" class="sticker" alt="Stiker BMI" onerror="this.style.display='none'">
    </div>

    <a href="index.php" class="back-btn">🔄 Hitung Lagi</a>
</div>

</body>
</html>
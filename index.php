<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator BMI Sehat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Animasi sederhana untuk hasil */
        .result {
            display: none;
            font-size: 20px;
            margin-top: 20px;
            padding: 10px;
            background-color: #f4f4f4;
            border-radius: 8px;
            animation: fadeIn 2s ease-in-out;
        }

        /* Animasi untuk hasil */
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

        /* Styling modern */
        body {
            font-family: 'Segoe UI', 'Arial', sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        /* Style input field */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .input-group input:focus {
            outline: none;
            border-color: #764ba2;
            box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.1);
        }

        .input-group input:hover {
            border-color: #667eea;
        }

        /* Unit indicator */
        .input-group {
            position: relative;
        }

        .unit {
            position: absolute;
            right: 15px;
            bottom: 12px;
            color: #999;
            font-size: 14px;
            font-weight: 500;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-family: inherit;
            position: relative;
            overflow: hidden;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        /* Button ripple effect */
        button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        button:active::after {
            width: 300px;
            height: 300px;
        }

        /* Result styling */
        .result {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            animation: fadeIn 0.8s ease-out;
            color: white;
            text-align: center;
        }

        .result.show {
            display: block;
        }

        /* Decorative elements */
        .decor {
            position: absolute;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(102,126,234,0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .decor-1 {
            top: -50px;
            right: -50px;
        }

        .decor-2 {
            bottom: -50px;
            left: -50px;
        }

        /* Info card */
        .info {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            font-size: 13px;
            color: #666;
            text-align: center;
            border-left: 4px solid #764ba2;
        }

        .info span {
            color: #764ba2;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .container {
                padding: 25px;
            }
            
            h2 {
                font-size: 26px;
            }
            
            button {
                font-size: 16px;
                padding: 12px;
            }
        }

        /* Loading animation */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        button.loading {
            animation: pulse 1s ease-in-out infinite;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Kalkulator BMI</h2>
    
    <form action="bmi.php" method="post" id="bmiForm">
        <div class="input-group">
            <label>🏋️‍♂️ Berat Badan</label>
            <input type="number" name="berat" placeholder="Masukkan berat badan" step="0.1" required>
            <span class="unit">kg</span>
        </div>
        
        <div class="input-group">
            <label>📏 Tinggi Badan</label>
            <input type="number" name="tinggi" placeholder="Masukkan tinggi badan" step="0.1" required>
            <span class="unit">cm</span>
        </div>
        
        <button type="submit" id="submitBtn">
            ✨ Hitung BMI ✨
        </button>
    </form>

    <!-- Tempat hasil BMI -->
    <div id="result" class="result"></div>
    
    <div class="info">
        💡 <span>Tips Sehat:</span> BMI ideal antara 18.5 - 24.9. Jaga pola makan dan olahraga teratur!
    </div>
</div>

<!-- Decorations -->
<div class="decor decor-1"></div>
<div class="decor decor-2"></div>

<script>
    // Menambahkan efek loading dan animasi pada form
    document.getElementById('bmiForm').addEventListener('submit', function(e) {
        const button = document.getElementById('submitBtn');
        button.innerHTML = '⏳ Menghitung...';
        button.classList.add('loading');
        
        // Optional: Tampilkan loading di result
        const resultDiv = document.getElementById('result');
        resultDiv.innerHTML = '<div style="text-align: center;">🔄 Sedang memproses data Anda...</div>';
        resultDiv.classList.add('show');
        
        // Simpan teks asli untuk dikembalikan jika perlu (opsional)
        setTimeout(function() {
            // Ini hanya fallback, sebenarnya akan redirect ke bmi.php
            // Tidak mengganggu proses submit yang sebenarnya
        }, 100);
    });
    
    // Efek input field yang lebih hidup
    const inputs = document.querySelectorAll('.input-group input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateX(5px)';
        });
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateX(0)';
        });
    });
</script>

</body>
</html>
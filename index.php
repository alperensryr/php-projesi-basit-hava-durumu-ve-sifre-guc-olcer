<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gelişmiş Şifre ve Hava Durumu Uygulaması</title>
    <style>
        /* CSS stilleri (Önceki stille aynı veya geliştirilmiş olabilir) */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4c3;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 400px;
            width: 90%;
            margin: 20px;
            padding: 20px;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #03a9f4;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }

        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: inset 0 2px 2px rgba(0, 0, 0, 0.1);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        form input[type="text"]:focus,
        form input[type="password"]:focus {
            border-color: #03a9f4;
            box-shadow: inset 0 2px 2px rgba(0, 0, 0, 0.1), 0 0 5px rgba(3, 169, 244, 0.5);
        }

        form button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #03a9f4;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        form button[type="submit"]:hover {
            background-color: #0390ca;
        }

        #result,
        #weather {
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
        }

        #feedback {
            margin-top: 10px;
            color: red;
            text-align: left;
        }

        .weather-info {
            margin-top: 20px;
            font-size: 18px;
            text-align: center;
        }

        .weather-info p {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Gelişmiş Şifre ve Hava Durumu Uygulaması</h2>

        <form method="post" action="">
            <label for="city">Şehir Girin:</label>
            <input type="text" name="city" id="city" required placeholder="Şehir adı girin...">

            <label for="password">Şifrenizi Girin:</label>
            <input type="password" name="password" id="password" required placeholder="Şifrenizi girin...">

            <button type="submit">Test Et ve Hava Durumu Göster</button>
        </form>

        <div id="result">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $password = $_POST["password"];
                $city = $_POST["city"];
                $strength = 0;
                $feedback = [];

                // Şifre Gücü Analizi
                if (strlen($password) >= 8)
                    $strength++;
                else
                    $feedback[] = "Şifre en az 8 karakter olmalıdır.";

                if (preg_match('/[A-Z]/', $password))
                    $strength++;
                else
                    $feedback[] = "Büyük harf içermelidir.";

                if (preg_match('/[a-z]/', $password))
                    $strength++;
                else
                    $feedback[] = "Küçük harf içermelidir.";

                if (preg_match('/[0-9]/', $password))
                    $strength++;
                else
                    $feedback[] = "Rakam içermelidir.";

                if (preg_match('/[^A-Za-z0-9]/', $password))
                    $strength++;
                else
                    $feedback[] = "Sembol içermelidir.";

                $common_passwords = ["123456", "password", "qwerty"];
                if (in_array($password, $common_passwords)) {
                    $feedback[] = "Ortak bir şifre kullanmayın.";
                    $strength = 0;
                }

                // Sonuç Gösterimi (Şifre)
                if ($strength <= 2) {
                    $result = "Zayıf Şifre";
                    $color = "red";
                } else if ($strength === 3) {
                    $result = "Orta Güçte Şifre";
                    $color = "orange";
                } else if ($strength === 4) {
                    $result = "Güçlü Şifre";
                    $color = "green";
                } else {
                    $result = "Süper Güçlü Şifre";
                    $color = "blue";
                }

                echo '<div style="color: ' . $color . '">' . $result . '</div>';
                if (!empty($feedback)) {
                    echo '<div id="feedback" style="color: red;"><ul><li>' . implode("</li><li>", $feedback) . '</li></ul></div>';
                }

                // Hava Durumu API İstegi 9c2f198e16068e1120faee9d75d1b6c5
                $api_key = "9c2f198e16068e1120faee9d75d1b6c5"; 
    $url = "http://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid=" . $api_key . "&units=metric";
                $response = @file_get_contents($url);
                if ($response) {
                    $data = json_decode($response, true);
                    if ($data && $data["cod"] == 200) {
                        $temperature = $data["main"]["temp"];
                        $description = $data["weather"][0]["description"];
                        $humidity = $data['main']['humidity'];
                        $windSpeed = $data['wind']['speed'];
                        $weather_html = "<h3>" . htmlspecialchars($city) . " Hava Durumu</h3>";
                        $weather_html .= "<p>Sıcaklık: " . $temperature . "°C</p>";
                        $weather_html .= "<p>Nem: " . $humidity . "%</p>";
                        $weather_html .= "<p>Rüzgar Hızı: " . $windSpeed . " m/s</p>";
                        $weather_html .= "<p>Durum: " . ucfirst($description) . "</p>";
                        echo "<div id='weather'>" . $weather_html . "</div>";
                    } else {
                        echo "<div id='weather'>Hava durumu bilgisi alınamadı. Lütfen şehri doğru girdiğinizden emin olun.</div>";
                    }
                } else {
                    echo "<div id='weather'>Hava durumu servisine bağlanılamadı.</div>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>
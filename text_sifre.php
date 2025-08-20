<?php
// API anahtarınızı buraya ekleyin
$apiKey = '9c2f198e16068e1120faee9d75d1b6c5';  // Verdiğiniz API anahtarı
$city = ''; // Şehir adı

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kullanıcıdan şehir adı alıyoruz
    $city = $_POST['city'];
    
    // API URL'sini oluşturuyoruz
    $apiUrl = 'http://api.openweathermap.org/data/2.5/weather?q=' . $city . '&appid=' . $apiKey . '&units=metric'; // Celsius için 'metric' birimini kullanıyoruz
    
    // API'ye GET isteği gönderiyoruz
    $response = file_get_contents($apiUrl);

    // JSON formatındaki cevabı çözümleyip diziye çeviriyoruz
    $data = json_decode($response, true);
    
    if ($data['cod'] == 200) {
        // Hava durumu verileri başarıyla alındığında
        $temperature = $data['main']['temp'];  // Sıcaklık
        $humidity = $data['main']['humidity'];  // Nem oranı
        $weatherDescription = $data['weather'][0]['description'];  // Hava durumu açıklaması
        $cityName = $data['name'];  // Şehir adı
    } else {
        // Hata durumunda
        $errorMessage = "Hava durumu verisi alınamadı. Lütfen şehri doğru girdiğinizden emin olun.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hava Durumu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
        }
        .container {
            max-width: 400px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .result {
            text-align: center;
            padding: 10px;
            margin-top: 20px;
            font-size: 18px;
        }
        .error {
            color: red;
        }
        .weather-info {
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hava Durumu Uygulaması</h2>
    
    <!-- Şehir girişi formu -->
    <form method="POST" action="">
        <label for="city">Şehir Adı:</label>
        <input type="text" name="city" id="city" required placeholder="Şehir adı girin...">
        <button type="submit">Hava Durumunu Göster</button>
    </form>
    
    <?php if (isset($errorMessage)): ?>
        <div class="result error">
            <?php echo $errorMessage; ?>
        </div>
    <?php elseif (!empty($city) && isset($temperature)): ?>
        <div class="result">
            <h3><?php echo htmlspecialchars($cityName); ?>'nın Hava Durumu</h3>
            <div class="weather-info">
                <p><strong>Sıcaklık:</strong> <?php echo $temperature; ?>°C</p>
                <p><strong>Nem:</strong> <?php echo $humidity; ?>%</p>
                <p><strong>Durum:</strong> <?php echo ucfirst($weatherDescription); ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"];
    $city = $_POST["city"];
    $strength = 0;
    $feedback = [];

    // Şifre Gücü Analizi
    if (strlen($password) >= 8) $strength++;
    else $feedback[] = "Şifre en az 8 karakter olmalıdır.";

    if (preg_match('/[A-Z]/', $password)) $strength++;
    else $feedback[] = "Büyük harf içermelidir.";

    if (preg_match('/[a-z]/', $password)) $strength++;
    else $feedback[] = "Küçük harf içermelidir.";

    if (preg_match('/[0-9]/', $password)) $strength++;
    else $feedback[] = "Rakam içermelidir.";

    if (preg_match('/[^A-Za-z0-9]/', $password)) $strength++;
    else $feedback[] = "Sembol içermelidir.";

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
        echo '<ul style="color: red;"><li>' . implode("</li><li>", $feedback) . '</li></ul>';
    }

    // Hava Durumu API İstegi
    $api_key = "9c2f198e16068e1120faee9d75d1b6c5"; // API anahtarınızı buraya girin!
    $url = "http://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid=" . $api_key . "&units=metric";
    $response = @file_get_contents($url);
    if($response){
        $data = json_decode($response, true);
        if ($data && $data["cod"] == 200) {
            $temperature = $data["main"]["temp"];
            $description = $data["weather"][0]["description"];
            $weather_html = "<p>Şehir: " . $city . "</p>";
            $weather_html .= "<p>Sıcaklık: " . $temperature . "°C</p>";
            $weather_html .= "<p>Açıklama: " . $description . "</p>";
            echo "<div id='weather'>" . $weather_html . "</div>";
        } else {
            echo "<div id='weather'>Hava durumu bilgisi alınamadı.</div>";
        }
    } else {
        echo "<div id='weather'>Hava durumu servisine bağlanılamadı.</div>";
    }
}
?>
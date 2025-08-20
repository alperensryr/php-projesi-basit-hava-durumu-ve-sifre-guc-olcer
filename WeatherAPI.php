<?php
class WeatherAPI {
    private $apiKey;
    private $baseUrl = 'https://api.openweathermap.org/data/2.5/';
    
    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }
    
    public function getCurrentWeather($city) {
        $url = $this->baseUrl . 'weather?q=' . urlencode($city) . '&units=metric&appid=' . $this->apiKey . '&lang=tr';
        $data = $this->makeRequest($url);
        
        return [
            'city' => $data['name'],
            'temp' => round($data['main']['temp']),
            'feels_like' => round($data['main']['feels_like']),
            'humidity' => $data['main']['humidity'],
            'pressure' => $data['main']['pressure'],
            'wind_speed' => $data['wind']['speed'],
            'description' => ucfirst($data['weather'][0]['description']),
            'icon' => $data['weather'][0]['icon']
        ];
    }
    
    public function get5DayForecast($city) {
        $url = $this->baseUrl . 'forecast?q=' . urlencode($city) . '&units=metric&appid=' . $this->apiKey . '&lang=tr&cnt=5';
        $data = $this->makeRequest($url);
        
        $forecast = [];
        foreach ($data['list'] as $item) {
            $date = date('d.m.Y', $item['dt']);
            $forecast[] = [
                'date' => $date,
                'temp' => round($item['main']['temp']),
                'description' => ucfirst($item['weather'][0]['description']),
                'icon' => $item['weather'][0]['icon']
            ];
        }
        
        return $forecast;
    }
    
    private function makeRequest($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            throw new Exception('API bağlantı hatası: ' . curl_error($ch));
        }
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($httpCode !== 200) {
            $error = json_decode($response, true);
            throw new Exception($error['message'] ?? 'Bilinmeyen hata oluştu');
        }
        
        curl_close($ch);
        return json_decode($response, true);
    }
}
?>
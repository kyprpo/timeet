<?php
$apiKey = "a2a3d7619459f4258ddad8585ed171a4"; 
$defaultCity = "Kyiv";

function getCityData($city, $apiKey) {
    $city = urlencode($city);
    $weatherUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";
    $weatherData = json_decode(@file_get_contents($weatherUrl), true);

    if (!$weatherData || !isset($weatherData["cod"]) || $weatherData["cod"] != 200) {
        return ["error" => "Місто не знайдено 😔"];
    }

    $timezone = $weatherData["timezone"];
    $localTimestamp = time() + $timezone;
    $localTime = gmdate("H:i", $localTimestamp);
    $hour = (int)gmdate("H", $localTimestamp);
    $isDay = $hour >= 6 && $hour < 18;

    $weatherIcon = $weatherData["weather"][0]["icon"];
    $weatherDesc = ucfirst($weatherData["weather"][0]["description"]);
    $temp = round($weatherData["main"]["temp"]);

    return [
        "city" => $weatherData["name"],
        "time" => $localTime,
        "isDay" => $isDay,
        "weather" => $weatherDesc,
        "temp" => $temp,
        "icon" => "https://openweathermap.org/img/wn/{$weatherIcon}@2x.png"
    ];
}

$city = $_GET["city"] ?? $defaultCity;
$data = getCityData($city, $apiKey);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Timeet — Час і погода</title>
<style>
body {
    font-family: system-ui, sans-serif;
    text-align: center;
    background: <?= $data["isDay"] ? "#e8f6ff" : "#0a0a23" ?>;
    color: <?= $data["isDay"] ? "#000" : "#fff" ?>;
    transition: background 0.5s;
}
.container {
    margin-top: 8%;
}
input, button, select {
    padding: 10px;
    font-size: 16px;
    margin: 5px;
    border-radius: 8px;
    border: none;
}
button {
    background: #007bff;
    color: #fff;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
.weather-icon {
    width: 100px;
    margin-top: 10px;
}
</style>
</head>
<body>
<div class="container">
    <h1>🌍 Timeet</h1>
    <form method="GET">
        <select name="city">
            <option <?= $city=="Kyiv"?"selected":"" ?>>Kyiv</option>
            <option <?= $city=="London"?"selected":"" ?>>London</option>
            <option <?= $city=="New York"?"selected":"" ?>>New York</option>
            <option <?= $city=="Tokyo"?"selected":"" ?>>Tokyo</option>
            <option <?= $city=="Paris"?"selected":"" ?>>Paris</option>
            <option <?= $city=="Sydney"?"selected":"" ?>>Sydney</option>
        </select>
        або введи своє:
        <input type="text" name="city" placeholder="Місто" />
        <button type="submit">Показати</button>
    </form>

    <?php if (!isset($data["error"])): ?>
        <h2><?= htmlspecialchars($data["city"]) ?></h2>
        <h3>🕒 <?= htmlspecialchars($data["time"]) ?></h3>
        <img class="weather-icon" src="<?= htmlspecialchars($data["icon"]) ?>" alt="Weather">
        <p><?= htmlspecialchars($data["weather"]) ?>, <?= $data["temp"] ?>°C</p>
        <p><?= $data["isDay"] ? "☀️ Зараз день" : "🌙 Зараз ніч" ?></p>
    <?php else: ?>
        <p style="color:red;">❌ <?= $data["error"] ?></p>
    <?php endif; ?>
</div>
</body>
</html>

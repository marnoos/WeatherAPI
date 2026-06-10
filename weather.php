<?php

$kota = $_GET['kota'] ?? 'Jakarta';

$url = "https://weather-api167.p.rapidapi.com/api/weather/forecast?place={$kota},ID&cnt=1&units=metric&type=three_hour&mode=json&lang=id";

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "x-rapidapi-key: addfe5a908msh84b57646d56be9fp13b3a1jsn09cb7ea6d60f",
        "x-rapidapi-host: weather-api167.p.rapidapi.com"
    ]
]);

$response = curl_exec($curl);

curl_close($curl);

header('Content-Type: application/json');
echo $response;

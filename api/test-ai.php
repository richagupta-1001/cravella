<?php
header("Content-Type: application/json; charset=UTF-8");

$url = "https://cravellabakery.kesug.com/api/ai-test.php";

$data = [
    "message" => "Hello Cravella AI"
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Status: " . $httpCode . "<br>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
?>

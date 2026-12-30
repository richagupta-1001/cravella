<?php
header("Content-Type: application/json; charset=UTF-8");

function responseJSON($success, $data, $status = 200) {
    http_response_code($status);
    echo json_encode(
        array_merge(["success" => $success], $data),
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

$configFile = dirname(__DIR__) . "/frostella_admin/config/gemini-config.php";

if (!file_exists($configFile)) {
    responseJSON(false, ["message" => "Gemini config file not found"], 500);
}

require_once $configFile;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responseJSON(false, ["message" => "POST request required"], 405);
}

$data = json_decode(file_get_contents("php://input"), true);
$message = trim($data["message"] ?? "");

if ($message === "") {
    responseJSON(false, ["message" => "Message is empty"], 400);
}

$systemPrompt = "You are Cravella AI, a friendly female virtual assistant for Cravella Bakery. Help customers with cakes, pastries, cupcakes, muffins, brownies, donuts, cookies and breads. Reply in Hindi or English according to the customer's language. Be polite, helpful and concise. Never invent product prices or stock availability.";

$payload = [
    "system_instruction" => [
        "parts" => [["text" => $systemPrompt]]
    ],
    "contents" => [
        [
            "role" => "user",
            "parts" => [["text" => $message]]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.7,
        "maxOutputTokens" => 500
    ]
];

$url = "https://generativelanguage.googleapis.com/v1beta/models/"
    . GEMINI_MODEL . ":generateContent?key=" . urlencode(GEMINI_API_KEY);

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 60
]);

$apiResponse = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($apiResponse === false) {
    responseJSON(false, ["message" => "Connection error: " . $curlError], 500);
}

$result = json_decode($apiResponse, true);

if ($httpCode < 200 || $httpCode >= 300) {
    responseJSON(false, [
        "message" => $result["error"]["message"] ?? "Gemini API error",
        "http_code" => $httpCode
    ], 500);
}

$reply = $result["candidates"][0]["content"]["parts"][0]["text"]
    ?? "Sorry, I could not generate a response.";

responseJSON(true, ["reply" => $reply]);

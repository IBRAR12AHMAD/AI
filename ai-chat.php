<?php
header("Content-Type: application/json");

/* Read user input */
$data = json_decode(file_get_contents("php://input"), true);
$message = trim($data['message'] ?? '');
if ($message === '') {
    echo json_encode(["reply" => "Empty message"]);
    exit;
}

/* Your OpenAI API key */
$apiKey = "sk-PASTE-YOUR-REAL-KEY-HERE";

/* Payload */
$payload = [
    "model" => "gpt-3.5-turbo",
    "messages" => [
        ["role" => "system", "content" => "You are Riphah University AI assistant. Answer clearly and politely."],
        ["role" => "user", "content" => $message]
    ],
    "temperature" => 0.7
];

/* CURL request */
$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
if ($response === false) {
    echo json_encode(["reply" => "Curl error"]);
    exit;
}
curl_close($ch);

/* Decode JSON */
$res = json_decode($response, true);

/* Extract AI reply */
$reply = $res['choices'][0]['message']['content'] ?? null;

if (!$reply) {
    echo json_encode([
        "reply" => "AI replied but no text",
        "debug" => $res
    ]);
    exit;
}

echo json_encode(["reply" => $reply]);

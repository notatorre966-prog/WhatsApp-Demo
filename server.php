<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit(json_encode(["erro" => "Método não permitido"]));
}

$data = json_decode(file_get_contents("php://input"), true);

$msg = trim($data["message"] ?? "");

if ($msg === "" || strlen($msg) > 500) {
    http_response_code(400);
    exit(json_encode(["erro" => "Mensagem inválida"]));
}

$entry = date("H:i:s") . " | " . $msg . PHP_EOL;

file_put_contents(
    __DIR__ . "/messages.log",
    $entry,
    FILE_APPEND | LOCK_EX
);

echo json_encode(["status" => "Mensagem recebida"]);

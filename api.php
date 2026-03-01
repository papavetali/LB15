<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION["user"])) {
    http_response_code(403);
    echo json_encode(["error" => "Доступ запрещён"]);
    exit;
}

$file = "tasks.json";
if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$tasks = json_decode(file_get_contents($file), true) ?? [];
$user = $_SESSION["user"];

$input = json_decode(file_get_contents("php://input"), true);

/* Добавление */
if (isset($input["action"]) && $input["action"] === "add") {

    if (trim($input["text"]) === "") {
        echo json_encode(["error"=>"Пустое поле"]);
        exit;
    }

    $tasks[] = [
        "id" => uniqid(),
        "user" => $user,
        "text" => htmlspecialchars($input["text"])
    ];
}

/* Удаление только своих задач */
if (isset($input["action"]) && $input["action"] === "delete") {

    foreach ($tasks as $key => $task) {

        if ($task["id"] === $input["id"] && $task["user"] === $user) {
            unset($tasks[$key]);
        }
    }
}

file_put_contents(
    $file,
    json_encode(array_values($tasks), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

$userTasks = array_filter($tasks, fn($t) => $t["user"] === $user);

echo json_encode([
    "status"=>"success",
    "tasks"=>array_values($userTasks)
]);
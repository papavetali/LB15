<?php
session_start();

$file = "users.json";
if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$users = json_decode(file_get_contents($file), true);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $password = trim($_POST["password"]);

    if ($name === "" || $password === "") {
        $error = "Все поля обязательны";
    } else {

        foreach ($users as $user) {
            if ($user["name"] === $name) {
                $error = "Пользователь уже существует";
                break;
            }
        }

        if (!isset($error)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $users[] = [
                "name" => $name,
                "password" => $hash
            ];

            file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Регистрация</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    background:white;
    padding:40px;
    border-radius:20px;
    width:350px;
    box-shadow:0 20px 40px rgba(0,0,0,0.3);
}
input,button{
    width:100%;
    padding:12px;
    margin-top:15px;
    border-radius:10px;
    border:1px solid #ccc;
}
button{
    background:#667eea;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{
    background:#5a67d8;
}
.error{
    color:red;
}
</style>
</head>
<body>
<div class="card">
<h2>Регистрация</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
<input type="text" name="name" placeholder="Имя">
<input type="password" name="password" placeholder="Пароль">
<button type="submit">Зарегистрироваться</button>
</form>

<br>
<a href="login.php">Уже есть аккаунт?</a>
</div>
</body>
</html>
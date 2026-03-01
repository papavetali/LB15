<?php
session_start();

$file = "users.json";
$users = json_decode(file_get_contents($file), true) ?? [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $password = trim($_POST["password"]);

    foreach ($users as $user) {
        if ($user["name"] === $name && password_verify($password, $user["password"])) {
            $_SESSION["user"] = $name;
            header("Location: index.php");
            exit;
        }
    }

    $error = "Неверный логин или пароль";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Вход</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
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
    background:#2a5298;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{
    background:#1e3c72;
}
.error{
    color:red;
}
</style>
</head>
<body>
<div class="card">
<h2>Вход</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
<input type="text" name="name" placeholder="Имя">
<input type="password" name="password" placeholder="Пароль">
<button type="submit">Войти</button>
</form>

<br>
<a href="register.php">Регистрация</a>
</div>
</body>
</html>
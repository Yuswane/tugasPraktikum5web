<?php
session_start();

$users = [
    "yuswane" => "wane",
];

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username])) {
        if ($users[$username] == $password) {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Password yang dimasukkan salah";
        }
    } else {
        $message = "Username tidak terdaftar";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Session</title>
    <style>
        body { font-family: Arial; margin: 0; }
        header, footer { background: #eee; text-align: center; padding: 10px; }
        .container { width: 300px; margin: 40px auto; }
        input { width: 100%; padding: 8px; margin: 5px 0; }
        button { width: 100%; padding: 8px; background: #4CAF50; color: white; border: none; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
<header><h2>HEADER</h2></header>
<div class="container">
    <h3>Login</h3>
    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p class="error"><?= $message ?></p>
</div>
<footer><p>FOOTER</p></footer>
</body>
</html>

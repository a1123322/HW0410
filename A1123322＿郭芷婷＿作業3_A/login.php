<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school_system");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if ($user = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        setcookie("user_id_cookie", $user['id'], time() + 3600, "/");

        header("Location: dashboard.php");
    } else {
        echo "帳號或密碼錯誤！";
    }
}
?>

<form method="post">
    帳號: <input type="text" name="username" required><br>
    密碼: <input type="password" name="password" required><br>
    <button type="submit">登入</button>
</form>
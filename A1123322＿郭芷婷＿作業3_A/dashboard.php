<?php
session_start();

// 檢查是否已登入 (Session 控制)
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$cookie_id = isset($_COOKIE['user_id_cookie']) ? $_COOKIE['user_id_cookie'] : "❌ Cookie 已刪除";

echo "<h1>歡迎, " . $_SESSION['username'] . "</h1>";
echo "<p>目前角色權限: <strong>" . $role . "</strong></p>";
echo "<p>從 Cookie 讀取的 User ID: <strong>" . $cookie_id . "</strong></p>";
?>

<hr>

<div style="padding: 10px; border: 1px solid #ccc;">
    <?php if ($role == 'student' || $role == 'teacher' || $role == 'admin'): ?>
        <p>✅ 學生功能：查看課程</p>
    <?php endif; ?>

    <?php if ($role == 'teacher' || $role == 'admin'): ?>
        <p>✅ 教師功能：輸入成績</p>
    <?php endif; ?>

    <?php if ($role == 'admin'): ?>
        <p>✅ 管理功能：管理帳號</p>
    <?php endif; ?>
</div>

<br>

<a href="clear_cookie.php"><button>僅刪除 Cookie</button></a>
<a href="logout.php"><button style="color: red;">登出系統 </button></a>
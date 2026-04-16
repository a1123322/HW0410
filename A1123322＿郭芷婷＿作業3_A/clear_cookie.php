<?php
setcookie("user_id_cookie", "", time() - 3600, "/");

header("Location: dashboard.php");
exit();
?>
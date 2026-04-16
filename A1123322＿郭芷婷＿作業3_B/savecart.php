<?php
session_start(); 

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $name = $_GET["name"];
    $price = $_GET["price"];

    $value = $name . "|" . $price;
    setcookie("cart[" . $id . "]", $value, time() + 3600);
    
    $_SESSION["msg"] = "已將 " . $name . " 加入購物車！";
}

header("Location: shoppingcart.php");
exit();
?>
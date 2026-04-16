<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>我的購物車</title>
</head>
<body>
    <h2>我的購物車內容</h2>

    <?php
    session_start();
    if (isset($_SESSION["msg"])) {
        echo "<p style='color:blue;'>" . $_SESSION["msg"] . "</p>";
        unset($_SESSION["msg"]); 
    }

    if (isset($_COOKIE["cart"])) {
        echo "<table border='1'>
                <tr>
                    <th>商品編號</th>
                    <th>商品名稱</th>
                    <th>價格</th>
                    <th>操作</th>
                </tr>";
        
        $total = 0;
        foreach ($_COOKIE["cart"] as $id => $value) {
            list($name, $price) = explode("|", $value);
            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>$name</td>";
            echo "<td>$price</td>";
            echo "<td><a href='delete.php?id=$id'>刪除</a></td>";
            echo "</tr>";
            $total += $price;
        }
        echo "<tr><td colspan='2'>總計</td><td colspan='2'>$total</td></tr>";
        echo "</table>";
    } else {
        echo "您的購物車是空的。";
    }
    ?>
    <br>
    <a href="catalog.php">繼續購物</a>
</body>
</html>
<?php
session_start();

if (!isset($_SESSION["products"])) {
    $_SESSION["products"] = [];
}

// -------- FUNCTION --------
function discount($price) {
    if ($price >= 100000) return 20;
    elseif ($price >= 50000) return 10;
    else return 5;
}

// -------- HANDLE FORM --------
if ($_SERVER["REQUEST_METHOD"] == "POST" && count($_SESSION["products"]) < 5) {
    $price = $_POST["price"];
    $disc  = discount($price);

    $_SESSION["products"][] = [
        "name" => $_POST["name"],
        "price" => $price,
        "discount" => $disc,
        "final" => $price - ($price * $disc / 100)
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kevin Shop</title>

<style>
body{font-family:Arial;background:#f2f4f7;padding:20px}
h1,h2{text-align:center;color:#2c3e50}
form{max-width:400px;margin:auto;background:#fff;padding:15px;border-radius:8px}
input,button{width:100%;padding:8px;margin:6px 0}
button{background:#27ae60;color:#fff;border:none;border-radius:5px}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ccc;padding:8px;text-align:center}
th{background:#27ae60;color:#fff}
</style>

</head>
<body>

<h1>Kevin Shop – Product System</h1>

<?php if (count($_SESSION["products"]) < 5): ?>
<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price (RWF)" required>
    <button>Add Product</button>
</form>
<?php else: ?>
<h2>Maximum 5 Products Reached</h2>
<?php endif; ?>

<h2>Available Products</h2>

<table>
<tr>
    <th>Product</th>
    <th>Price (RWF)</th>
    <th>Discount (%)</th>
    <th>Final Price</th>
</tr>

<?php if (!empty($_SESSION["products"])): ?>
    <?php foreach ($_SESSION["products"] as $p): ?>
    <tr>
        <td><?= $p["name"] ?></td>
        <td><?= number_format($p["price"]) ?></td>
        <td><?= $p["discount"] ?>%</td>
        <td><?= number_format($p["final"]) ?></td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="4">No products added</td></tr>
<?php endif; ?>

</table>

</body>
</html>
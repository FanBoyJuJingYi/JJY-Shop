<?php
include('includes/Database.php');

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $quantity = isset($_GET["quantity"]) ? $_GET["quantity"] : "";
    $productId = isset($_GET["productId"]) ? $_GET["productId"] : "";
    $userId = isset($_GET["userId"]) ? $_GET["userId"] : "";
    
    Database::addToCart($productId, $userId, $quantity);


    $previousPage = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    $_SESSION['alert'] = [
        'type' => 'success',
        'message' => 'thêm vào giỏ hàng thành công'
    ];
    header("Location: $previousPage");
    exit();
} else {
    echo "<h2>Error: Invalid request method</h2>";
}
?>

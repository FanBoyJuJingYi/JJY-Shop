<?php

include_once 'includes/Database.php';
$database = new Database();
$db = $database->getConnection();


if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Truy vấn SQL để xóa sản phẩm
    $query = "DELETE FROM order WHERE order_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("i", $id);

    // Thực hiện truy vấn
    if($stmt->execute()){
        header("Location: admin.php");
        exit();
    } else {
        
        echo "Xóa sản phẩm thất bại.";
    }

    $stmt->close();
    $db->close();
} else {
    echo "ID sản phẩm không hợp lệ.";
}
?>

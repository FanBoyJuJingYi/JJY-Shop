<?php

include('includes/Database.php');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $name = $_GET['name'];
    $price = $_GET['price'];
    $quantity = $_GET['quantity'];
    $category_id = $_GET['category_id'];
    $description = $_GET['description'];
    $image = $_GET['file_img'];
    $image2 = $_GET['file_img2'];
    $image3 = $_GET['file_img3'];
    
    if (empty($name) || empty($price) || empty($quantity) || empty($category_id) || empty($description)) {
 
        echo 'Vui lòng điền đầy đủ thông tin sản phẩm.';
        exit();
    }

    $uploadedImages = handleImageUpload();

    $result = Database::insertProduct($name, $price, $quantity, $category_id, $description, $image, $image2, $image3);


    header('Location: admin.php');
    exit();

} else {

    header('Location: addproduct.php');
    exit();
}



?>
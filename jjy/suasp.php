<?php
// themsanpham.php

include('includes/Database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $productId = isset($_POST['id']) ? $_POST['id'] : '';
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';


    $ab = $description;

    if (empty($name) || empty($price) || empty($quantity) || empty($category_id) || empty($description)) {
   
        echo 'Vui lòng điền đầy đủ thông tin sản phẩm.';
        exit();
    }

    $uploadDirectory = 'C:/laragon/www/jjy/assets/images/';

 
    function handleFileUpload($file, $targetDirectory)
    {
        $targetFile = $targetDirectory . basename($file['name']);

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
           
            return basename($file['name']);
        } else {
          
            return false;
        }
    }


    $productInfo = Database::getProductById($productId);


    $file1 = $_FILES['file_img'];
    $imageName1 = handleFileUpload($file1, $uploadDirectory);
    if (!isset($imageName1) || empty($imageName1)) {
   
        $imageName1 = $productInfo['image'];
    }


    $file2 = $_FILES['file_img2'];
    $imageName2 = handleFileUpload($file2, $uploadDirectory);
    if (!isset($imageName2) || empty($imageName2)) {
       
        $imageName2 = $productInfo['image2'];
    }

    $file3 = $_FILES['file_img3'];
    $imageName3 = handleFileUpload($file3, $uploadDirectory);
    if (!isset($imageName3) || empty($imageName3)) {
    
        $imageName3 = $productInfo['image3'];
    }

    $result = Database::updateProduct($productId, $name, $price, $quantity, $category_id, $description, $imageName1, $imageName2, $imageName3);

  

 
    header('Location: admin.php');
    exit();
} else {
   
    header('Location: edit-product.php');
    exit();
}
?>
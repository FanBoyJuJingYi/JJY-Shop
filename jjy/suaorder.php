<?php
include('includes/Database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $productId = isset($_POST['id']) ? $_POST['id'] : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';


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
    $productInfo = Database::getOrderById($productId);
    $file2 = $_FILES['file_img2'];
    $imageName2 = handleFileUpload($file2, $uploadDirectory);
    if (!isset($imageName2) || empty($imageName2)) {
        $imageName2 = $productInfo['image_order'];
    }


    $result = Database::updateOrder($productId, $category_id, $imageName2);

    header('Location: quanlydonhang.php');
    exit();
} else {
    
    exit();
}
?>
<?php
include('includes/Database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES);
    $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_SANITIZE_NUMBER_INT);
    $description = htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES);

 
    if (empty($name) || empty($price) || empty($quantity) || empty($category_id) || empty($description)) {
        echo 'Vui lòng điền đầy đủ thông tin sản phẩm.';
        exit();
    }

    $uploadDirectory = 'C:/laragon/www/jjy/assets/images/';

 
    function handleFileUpload($file, $targetDirectory)
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif']; 
        $maxFileSize = 2 * 1024 * 1024; 

        // Kiểm tra lỗi tệp
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

 
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedExtensions)) {
            return false;
        }

    
        if ($file['size'] > $maxFileSize) {
            return false;
        }

  
        $uniqueName = uniqid('img_', true) . '.' . $fileExtension;
        $targetFile = $targetDirectory . $uniqueName;

  
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $uniqueName; 
        }

        return false;
    }


    $file1 = $_FILES['file_img'];
    $file2 = $_FILES['file_img2'];
    $file3 = $_FILES['file_img3'];

    $imageName1 = handleFileUpload($file1, $uploadDirectory);
    $imageName2 = handleFileUpload($file2, $uploadDirectory);
    $imageName3 = handleFileUpload($file3, $uploadDirectory);


    if (!$imageName1 || !$imageName2 || !$imageName3) {
        echo "Lỗi khi tải lên hình ảnh. Vui lòng kiểm tra lại.";
        exit();
    }


    $result = Database::insertProduct($name, $price, $quantity, $category_id, $description, $imageName1, $imageName2, $imageName3);

    if (!$result) {
        header('Location: admin.php');
        exit();
    }
    header('Location: admin.php');
    exit();
} else {
    header('Location: addproduct.php');
    exit();
}

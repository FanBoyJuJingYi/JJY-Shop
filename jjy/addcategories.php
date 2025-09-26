<?php
// Kết nối cơ sở dữ liệu
include('includes/Database.php');

// Xử lý khi form được gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ form
    $category_name = $_POST['category_name'];

    // Kiểm tra xem các trường có bị bỏ trống không
    if (empty($category_name)) {
        echo 'Vui lòng điền đầy đủ thông tin danh mục.';
        exit();
    }

    // Xử lý ảnh upload
    $uploadedImage = handleImageUpload();

    if ($uploadedImage['status'] === 'error') {
        echo $uploadedImage['message'];
        exit();
    }

    // Lấy đường dẫn ảnh đã upload
    $category_image = $uploadedImage['image'];

    // Thực thi câu lệnh thêm danh mục vào cơ sở dữ liệu
    $result = Database::insertCategory($category_name, $category_image);

    if ($result) {
        header('Location: admin.php'); // Chuyển hướng đến trang quản lý admin
        exit();
    } else {
        echo 'Có lỗi xảy ra khi thêm danh mục.';
        exit();
    }
}

// Hàm xử lý upload ảnh
function handleImageUpload() {
    if (isset($_FILES['file_img']) && $_FILES['file_img']['error'] === 0) {
        $file = $_FILES['file_img'];
        $targetDir = 'assets/images/';
        $targetFile = $targetDir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Kiểm tra định dạng file ảnh
        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        if (!in_array($imageFileType, $allowedExtensions)) {
            return ['status' => 'error', 'message' => 'Chỉ hỗ trợ các định dạng ảnh: JPG, JPEG, PNG!'];
        }

        // Di chuyển file ảnh vào thư mục
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return ['status' => 'success', 'image' => $targetFile]; // Lưu đường dẫn ảnh vào mảng
        } else {
            return ['status' => 'error', 'message' => 'Có lỗi xảy ra khi tải ảnh lên!'];
        }
    }

    return ['status' => 'error', 'message' => 'Không có ảnh được tải lên!'];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Danh Mục</title>
    <!-- Thêm Bootstrap 5 từ CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Thêm Danh Mục</h2>

        <!-- Form thêm danh mục -->
        <form action="addcategories.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="category_name" class="form-label">Tên Danh Mục</label>
                <input type="text" class="form-control" id="category_name" name="category_name" required>
            </div>

            <div class="mb-3">
                <label for="file_img" class="form-label">Ảnh Danh Mục</label>
                <input type="file" class="form-control" id="file_img" name="file_img" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Thêm Danh Mục</button>
        </form>

        <div class="mt-4 text-center">
            <a href="admin.php" class="btn btn-secondary">Quay lại trang Admin</a>
        </div>
    </div>
</body>

</html>

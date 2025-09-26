<?php
include('includes/Database.php');

if (isset($_GET['id'])) {
    $categoryId = $_GET['id'];

    $sql = "SELECT COUNT(*) FROM products WHERE category_id = ?";
    $result = Database::query($sql, 'i', $categoryId);
    $count = $result->fetch_row()[0];

    if ($count > 0) {
      
        alert('error', 'Danh mục vẫn còn hàng đang tồn tại.');
    } else {
       
        $deleteSql = "DELETE FROM categories WHERE id = ?";
        $deleteResult = Database::query($deleteSql, 'i', $categoryId);

        if ($deleteResult) {
            alert('success', 'Danh mục đã được xóa thành công!');
        } else {
            alert('error', 'Danh mục còn sản phẩm, không thể xóa danh mục!');
        }
    }
} else {
   
    alert('error', 'Không có danh mục nào được chọn để xóa.');
}

header('Location: quanlydanhmuc.php');
exit();
?>

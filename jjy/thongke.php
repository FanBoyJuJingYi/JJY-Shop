<?php
include('includes/Database.php');
if (!isset($_SESSION['admin'])) {
  alert('danger', 'Bạn cần đăng nhập để truy cập trang này.');
  header('location: login_admin.php');
  exit('Bạn chưa đăng nhập!');
}
    _header('Admin');
?>

<!-- Main Navigation -->
<header>
  <!-- Sidebar -->
  <nav id="sidebarMenu" class="collapse d-lg-block sidebar collapse bg-white">
    <div class="position-sticky">
      <div class="list-group list-group-flush mx-3 mt-4">
      <a href="admin.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-area fa-fw me-3"></i><span>Quản lý sản phẩm</span>
        </a>
        <a href="admin.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-area fa-fw me-3"></i><span>Quản lý sản phẩm</span>
        </a>
        <a href="quanlynguoidung.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-line fa-fw me-3"></i><span>Quản lý người dùng</span>
        </a>
        <a href="quanlydonhang.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-pie fa-fw me-3"></i><span>Quản lý đơn hàng</span>
        </a>
        <a href="quanlydanhmuc.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-bar fa-fw me-3"></i><span>Quản lý danh mục</span>
        </a>
        <a href="chat.php" class="list-group-item list-group-item-action py-2 ripple">
          <i class="fas fa-chart-bar fa-fw me-3"></i><span>Chat</span>
        </a>
        <a href="thongke.php" class="list-group-item list-group-item-action py-2 ripple active">
          <i class="fas fa-money-bill fa-fw me-3"></i><span>Thống kê</span>
        </a>
      </div>
    </div>
  </nav>
  <!-- Sidebar -->

  <!-- Navbar -->
  <nav id="main-navbar" class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#sidebarMenu">
        <i class="fas fa-bars"></i>
      </button>
      <a class="navbar-brand" href="#">
        <img src="https://mdbcdn.b-cdn.net/img/logo/mdb-transaprent-noshadows.webp" height="25" alt="MDB Logo">
      </a>
    </div>
  </nav>
  <!-- Navbar -->
</header>
<style>
  body {
      background-color: #fbfbfb;
  }
  .sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    width: 240px;
  }
</style>

<!-- Main Layout -->
<div class="container" style="margin-left:300px;">
  <main style="margin-top: 58px;">
    <div class="container pt-4"></div>
  </main>

  <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container">
      <a href="admin.php">
        <img src="assets/icon/husc_logo.png" width="50" height="50" class="ms-auto" style="margin-right: 100px;" alt="HUSC Logo">
      </a>
      <form class="input-group mx-auto" style="width: 400px" action="thongke.php" method="GET">
        <input type="search" class="form-control" name="search_query" placeholder="Nhập truy vấn" aria-label="Tìm kiếm" />
        <button class="btn btn-outline-primary" type="submit">Tìm kiếm</button>
      </form>
    </div>
  </nav>

  <?php

    $search_query = isset($_GET['search_query']) ? $_GET['search_query'] : '';
    $search_condition = $search_query ? "AND p.product_name LIKE ?" : '';


    echo '
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-md-10 text-center">
            <div class="heading pb-4">
              <h2>Thống kê doanh thu sản phẩm đã bán</h2>
              <br>
            </div>
          </div>
        </div>
    ';

    // Câu lệnh SQL
    $sql = "
    SELECT p.product_name, p.price, p.quantity, c.category_name, 
           SUM(od.order_quantity * p.price) AS total_revenue
    FROM products p
    LEFT JOIN order_detail od ON p.product_id = od.product_id
    LEFT JOIN `order` o ON od.order_id = o.order_id
    LEFT JOIN categories c ON p.category_id = c.category_id
    WHERE od.order_quantity > 0 $search_condition
    GROUP BY p.product_name, p.price, p.quantity, c.category_name
    ";


    $mysqli = Database::getConnection();


    if ($search_query) {
        $stmt = $mysqli->prepare($sql);
        $search_term = "%" . $search_query . "%";
        $stmt->bind_param('s', $search_term);
    } else {
        $stmt = $mysqli->prepare($sql); 
    }
    
    $stmt->execute();
    $result = $stmt->get_result();

   
    $total_revenue_all_products = 0;

    if ($result && mysqli_num_rows($result) > 0) {
      echo '
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng tồn</th>
                <th>Tổng doanh thu</th>
                <th>Danh mục</th>
              </tr>
            </thead>
            <tbody>';
      
      while ($row = mysqli_fetch_assoc($result)) {
        $total_revenue_all_products += $row['total_revenue']; // Tính tổng doanh thu cho tất cả sản phẩm đã bán
        
        echo "
          <tr>
            <td>{$row['product_name']}</td>
            <td>" . number_format($row['price'], 0, ',', '.') . " $</td>
            <td>{$row['quantity']}</td>
            <td>" . number_format($row['total_revenue'], 0, ',', '.') . " $</td>
            <td>{$row['category_name']}</td>
          </tr>
        ";
      }
      echo '
        </tbody>
      </table>
    </div>';

    
      echo "<h4>Tổng doanh thu từ các sản phẩm đã bán: " . number_format($total_revenue_all_products, 0, ',', '.') . " $</h4>";
    } else {
      echo "<p>Không có sản phẩm nào đã bán.</p>";
    }
  ?>
</div>
<!-- Main Layout -->

<?php
include('includes/Database.php');
if (isset($_SESSION['alert'])) { ?>

    <div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show position-fixed shadow" 
         style="top: 20px; right: 20px; min-width: 350px; z-index: 1050; margin:0; padding:0;">
        <strong>Thông báo:</strong> <?= $_SESSION['alert']['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    
<?php unset($_SESSION['alert']); } 
_header('Login Page');

$thongBaoLoiDangNhap = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $emailOrUsername = $_POST['email'];
        $password = $_POST['password'];

        $passwords = Database::generateMD5($password); 
        $query = Database::query("SELECT * FROM users WHERE (email = '$emailOrUsername' OR username = '$emailOrUsername') AND password = '$passwords'");

        $user = $query->fetch_array();

        if ($user) {
            if ($user['role'] == 'admin') {
                header("location: admin.php?id=" . $user['id']);
                exit();
            } else {
                $_SESSION['user'] = $user;
                $_SESSION['name'] = $user['name'];
                $_SESSION['id'] = $user['user_id'];
                header("location: index.php?id=" . $user['user_id']);
                exit();
            }
        } else {
            $thongBaoLoiDangNhap = 'Email hoặc tên đăng nhập và mật khẩu không đúng.';
        }
    } else {
        $thongBaoLoiDangNhap = 'Vui lòng điền đầy đủ thông tin đăng nhập.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login V16</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
    <link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" type="text/css" href="css/util.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
</head>
<body>

    <div class="limiter">
        <div class="container-login100" style="background-image: url('images/bg-01.jpg');">
            <div class="wrap-login100 p-t-30 p-b-50">
                <span class="login100-form-title p-b-41">
                    Account Login
                </span>

                <!-- Hiển thị thông báo lỗi -->
                <?php if ($thongBaoLoiDangNhap): ?>
                    <div class="alert alert-danger"><?php echo $thongBaoLoiDangNhap; ?></div>
                <?php endif; ?>

                <!-- Form đăng nhập -->
                <form class="login100-form validate-form p-b-33 p-t-5" method="POST" action="">
                    <div class="wrap-input100 validate-input" data-validate="Enter username">
                        <input class="input100" type="text" name="email" placeholder="Email hoặc Tên đăng nhập">
                        <span class="focus-input100" data-placeholder="&#xe82a;"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter password">
                        <input class="input100" type="password" name="password" placeholder="Mật khẩu">
                        <span class="focus-input100" data-placeholder="&#xe80f;"></span>
                    </div>

                    <div class="container-login100-form-btn m-t-32">
                        <button class="login100-form-btn">
                            Đăng nhập
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div id="dropDownSelect1"></div>

    <script src="vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="vendor/animsition/js/animsition.min.js"></script>
    <script src="vendor/bootstrap/js/popper.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/daterangepicker/moment.min.js"></script>
    <script src="vendor/daterangepicker/daterangepicker.js"></script>
    <script src="vendor/countdowntime/countdowntime.js"></script>
    <script src="js/main.js"></script>

</body>
</html>

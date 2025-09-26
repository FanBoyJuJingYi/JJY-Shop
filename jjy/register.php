<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/Database.php');

_header('Register Page');

$thongBaoLoiDangKy = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'] ;
    $phonenumber = $_POST['phonenumber'] ;
    $name = $_POST['name'] ; 
    $email = $_POST['email'] ;

    if ($username && $password && $phonenumber && $name && $email) {
        $passwords = Database::generateMD5($password);

        $checkUserQuery = Database::query("SELECT * FROM users WHERE email = '$email' OR username = '$username'");
        if ($checkUserQuery->num_rows > 0) {
            $thongBaoLoiDangKy = 'Tên đăng nhập hoặc email đã tồn tại.';
        } else {
            $insertQuery = Database::query("INSERT INTO users (username, password, phonenumber, name, email) VALUES 
                ('$username', '$passwords', '$phonenumber', '$name', '$email')");
            if ($insertQuery) {
                $_SESSION['alert'] = ['type' => 'success', 'message' => 'Đăng ký thành công! Vui lòng đăng nhập.'];
                header("location: login.php");
                exit();
            } else {
                $_SESSION['alert'] = ['type' => 'success', 'message' => 'Đăng ký thành công! Vui lòng đăng nhập.'];
                header("location: login.php");
                exit();
            }
        }
    } else {
        $thongBaoLoiDangKy = 'Vui lòng điền đầy đủ thông tin đăng ký.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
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
                    Create an Account
                </span>

                <!-- Hiển thị thông báo lỗi -->
                <?php if ($thongBaoLoiDangKy): ?>
                    <div class="alert alert-danger"><?php echo $thongBaoLoiDangKy; ?></div>
                <?php endif; ?>

                <!-- Form đăng ký -->
                <form class="login100-form validate-form p-b-33 p-t-5" method="POST" action="">
                    <div class="wrap-input100 validate-input" data-validate="Enter username">
                        <input class="input100" type="text" name="username" placeholder="Tên đăng nhập">
                        <span class="focus-input100" data-placeholder="&#xe82a;"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter name">
                        <input class="input100" type="text" name="name" placeholder="Tên đầy đủ">
                        <span class="focus-input100" data-placeholder="&#xe82a;"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter phone number">
                        <input class="input100" type="text" name="phonenumber" placeholder="Số điện thoại">
                        <span class="focus-input100" data-placeholder="&#xe830;"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter email">
                        <input class="input100" type="email" name="email" placeholder="Email">
                        <span class="focus-input100" data-placeholder="&#xe82a;"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter password">
                        <input class="input100" type="password" name="password" placeholder="Mật khẩu">
                        <span class="focus-input100" data-placeholder="&#xe80f;"></span>
                    </div>

                    <div class="container-login100-form-btn m-t-32">
                        <button class="login100-form-btn">
                            Đăng ký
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

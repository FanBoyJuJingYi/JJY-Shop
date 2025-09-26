<?php
include('includes/Database.php');

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $name = isset($_GET["name"]) ? $_GET["name"] : "";
    $username = isset($_GET["username"]) ? $_GET["username"] : "";
    $email = isset($_GET["email"]) ? $_GET["email"] : "";
    $phoneNumber = isset($_GET["phone"]) ? $_GET["phone"] : "";
    $password = isset($_GET["password"]) ? $_GET["password"] : "";
    $repassword = isset($_GET["repassword"]) ? $_GET["repassword"] : "";

    if ($password != $repassword) {
        $_SESSION["error"] = "Mật khẩu và xác nhận mật khẩu không trùng khớp";
        header("location: register.php");
        exit(); 
    }
    Database::insertUserWithCart($username, $email, $repassword, $phoneNumber, $name);

    $passwords = Database::generateMD5($repassword);
    $query = Database::query("SELECT * FROM users WHERE (email = '$email' OR username = '$username') AND password = '$passwords'");

    $user = $query->fetch_array();



    $_SESSION['user'] = $user;
    $_SESSION['name'] = $user['name']; 
    $_SESSION['id'] = $user['user_id']; 
    header("location: index.php?id=" . $user['user_id']);
    exit();

} else {
    echo "<h2>Error: Invalid request method</h2>";
}
?>
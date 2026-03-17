<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dbConnection = mysqli_connect('localhost', 'root', '', 'baitaplon');
    if (!$dbConnection) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }

    $email = trim($_POST['exampleInputEmail1']);
    $plainPassword = trim($_POST['exampleInputPassword1']);
    $passwordHash = SHA1($plainPassword);
    $safeEmail = mysqli_real_escape_string($dbConnection, $email);
    $safePasswordHash = mysqli_real_escape_string($dbConnection, $passwordHash);
    $safePlainPassword = mysqli_real_escape_string($dbConnection, $plainPassword);

    $userLoginQuery = "SELECT * FROM login_user WHERE user_email = '$safeEmail' AND user_pass = '$safePasswordHash'";
    $userLoginResult = mysqli_query($dbConnection, $userLoginQuery);
    $userRow = mysqli_fetch_array($userLoginResult);
    $userId = isset($userRow['user_id']) ? $userRow['user_id'] : null;

    // Ho tro du lieu admin cu (mat khau plain text) va du lieu moi (SHA1).
    $adminLoginQuery = "SELECT * FROM login_admin WHERE ad_email = '$safeEmail' AND (ad_pass = '$safePasswordHash' OR ad_pass = '$safePlainPassword')";
    $adminLoginResult = mysqli_query($dbConnection, $adminLoginQuery);

// Kiểm tra đăng nhập user hoặc admin
    if (mysqli_num_rows($userLoginResult) > 0) {
        session_start();
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'user';
        $_SESSION['id_user'] = $userId;
        echo 'Đăng nhập thành công!';
        echo '<meta http-equiv="refresh" content="1;url=../PHP/Category.php?id_user=' . $userId . '">';
    } 
    elseif (mysqli_num_rows($adminLoginResult) > 0) {
        session_start();
        $_SESSION['admin_email'] = $email;
        $_SESSION['user_role'] = 'admin'; 
        echo 'Đăng nhập thành công với quyền quản trị!';
        echo '<meta http-equiv="refresh" content="1;url=../PHP/Admin.php">';
    } 
    else {
        echo 'Tài khoản chưa được đăng ký hoặc thông tin không đúng.';
    }

    mysqli_close($dbConnection);
}
?>

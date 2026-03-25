<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect('localhost', 'root', '', 'baitaplon');
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }

 // Lấy thông tin
    // Lấy thông tin và escape để tránh SQL injection
    $firstname = mysqli_real_escape_string($conn, $_POST['exampleInputFirstName']);
    $lastname = mysqli_real_escape_string($conn, $_POST['exampleInputLastName']);
    $email = mysqli_real_escape_string($conn, $_POST['exampleInputEmail']);
    $password = $_POST['exampleInputPassword'];
    $mahoa = SHA1($password);

    // Kiểm tra chỉ email đã tồn tại (không kiểm tra lastname)
    $checkEmail = "SELECT * FROM login_user WHERE user_email = '$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($result) > 0) {
        echo '<div class="alert alert-danger" role="alert">Email đã tồn tại. Vui lòng sử dụng email khác.</div>';
    } else {
        $sql = "INSERT INTO login_user (user_firstname, user_lastname, user_pass, user_email, user_ngaytaotk) 
                VALUES ('$firstname', '$lastname', '$mahoa', '$email', NOW())";

        if (mysqli_query($conn, $sql)) {
            echo 'Tài khoản được tạo thành công!';
            echo '<button id="btnLogin" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#loginModal">Đăng nhập ngay</button>';
        } else {
            echo '<div class="alert alert-danger" role="alert">Lỗi: ' . mysqli_error($conn) . '</div>';
        }
    }

    mysqli_close($conn);
}
?>

<?php
session_start();
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_email']) || $_SESSION['user_role'] !== 'user') {
    echo json_encode(array('success' => false, 'message' => 'Bạn chưa đăng nhập !!!'));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $link = mysqli_connect('localhost', 'root', '', 'baitaplon');
    if (!$link) {
        echo json_encode(array('success' => false, 'message' => 'Kết nối thất bại: ' . mysqli_connect_error()));
        exit();
    }

    $product_id = mysqli_real_escape_string($link, $_POST['product_id']);

    // Lấy giỏ hàng của user
    $query_giohang = "SELECT gh_id FROM giohang WHERE gh_iduser = '$id_user'";
    $result_giohang = mysqli_query($link, $query_giohang);
    
    if ($result_giohang && ($row_giohang = mysqli_fetch_assoc($result_giohang))) {
        $gh_id = $row_giohang['gh_id'];

        $query_delete = "DELETE FROM giohang_chitiet WHERE gh_id = '$gh_id' AND ctgh_id = '$product_id'";
        $result_delete = mysqli_query($link, $query_delete);
        if (!$result_delete) {
            echo json_encode(array('success' => false, 'message' => 'Không thể xóa sản phẩm khỏi giỏ hàng.'));
            mysqli_close($link);
            exit();
        }

        // Cập nhật tổng tiền sau khi xóa sản phẩm
        $query_tongtien = "SELECT COALESCE(SUM(ctgh_tongtien), 0) AS tongtien_giohang FROM giohang_chitiet WHERE gh_id = '$gh_id'";
        $result_tongtien = mysqli_query($link, $query_tongtien);
        
        if ($result_tongtien && ($row_tongtien = mysqli_fetch_assoc($result_tongtien))) {
            $tongtien_giohang = $row_tongtien['tongtien_giohang'];
            $query_update_tongtien = "UPDATE giohang SET gh_tongtien = '$tongtien_giohang' WHERE gh_id = '$gh_id'";
            mysqli_query($link, $query_update_tongtien);
            echo json_encode(array('success' => true, 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng!', 'cart_total' => (float)$tongtien_giohang));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Không thể cập nhật tổng tiền giỏ hàng.'));
        }
    } else {
        echo json_encode(array('success' => false, 'message' => 'Không tìm thấy giỏ hàng!'));
    }

    mysqli_close($link);
} else {
    echo json_encode(array('success' => false, 'message' => 'Phương thức không hợp lệ.'));
}
?>

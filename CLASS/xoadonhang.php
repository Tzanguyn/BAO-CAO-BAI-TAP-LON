<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$id_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;
if (!isset($_SESSION['user_email']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'user' || $id_user <= 0) {
    echo json_encode(array('success' => false, 'message' => 'Bạn cần đăng nhập để hủy đơn hàng.'));
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'baitaplon');
if (!$conn) {
    echo json_encode(array('success' => false, 'message' => 'Kết nối thất bại: ' . mysqli_connect_error()));
    exit;
}

if (isset($_POST['dh_id'])) {
    $dh_id = (int)$_POST['dh_id'];

    $query_check = "SELECT dh_id FROM donhang WHERE dh_id = '$dh_id' AND user_id = '$id_user' LIMIT 1";
    $result_check = mysqli_query($conn, $query_check);
    if (!$result_check || mysqli_num_rows($result_check) === 0) {
        echo json_encode(array('success' => false, 'message' => 'Bạn không có quyền hủy đơn hàng này.'));
        mysqli_close($conn);
        exit;
    }

// Xóa chi tiết đơn hàng
    $query_xoa_ctdh = "DELETE FROM donhang_chitiet WHERE dh_id = '$dh_id'";
    $result_xoa_ctdh = mysqli_query($conn, $query_xoa_ctdh);
    if (!$result_xoa_ctdh) {
        echo json_encode(array('success' => false, 'message' => 'Lỗi xóa chi tiết đơn hàng!'));
        mysqli_close($conn);
        exit;
    }

// Xóa đơn hàng
    $query_xoa_dh = "DELETE FROM donhang WHERE dh_id = '$dh_id' AND user_id = '$id_user'";
    $result_xoa_dh = mysqli_query($conn, $query_xoa_dh);
    if (!$result_xoa_dh) {
        echo json_encode(array('success' => false, 'message' => 'Lỗi xóa đơn hàng!'));
        mysqli_close($conn);
        exit;
    }

// Xóa vận chuyển
    $query_xoa_vc = "DELETE FROM vanchuyen WHERE dh_id = '$dh_id' AND user_id = '$id_user'";
    $result_xoa_vc = mysqli_query($conn, $query_xoa_vc);
    if (!$result_xoa_vc) {
        echo json_encode(array('success' => false, 'message' => 'Lỗi xóa thông tin vận chuyển!'));
        mysqli_close($conn);
        exit;
    }

    echo json_encode(array('success' => true, 'message' => 'Đơn hàng đã được hủy thành công!'));
} else {
    echo json_encode(array('success' => false, 'message' => 'Không nhận được ID đơn hàng!'));
}

mysqli_close($conn);
?>

<?php
if (session_id() == '') {
    session_start();
}
if (!isset($_SESSION['admin_email']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo '<meta http-equiv="refresh" content="0;url=../index.php">';
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "baitaplon");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

$valid_statuses = array('Cho_xac_nhan', 'Da_thanh_toan', 'Thanhtoan_Thatbai', 'Dang_giao', 'Da_giao', 'Da_huy');

// cập nhật trạng thái đơn hàng
if (isset($_POST['update_status'])) {
    $dh_id = isset($_POST['dh_id']) ? (int)$_POST['dh_id'] : 0;
    $trangthai = isset($_POST['trangthai']) ? $_POST['trangthai'] : '';

    if ($dh_id > 0 && in_array($trangthai, $valid_statuses)) {
        $sql_update = "UPDATE donhang SET dh_trangthai = '$trangthai' WHERE dh_id = '$dh_id'";
        mysqli_query($conn, $sql_update);
    }
}

// xóa đơn hàng
if (isset($_POST['delete_order'])) {
    $dh_id = isset($_POST['dh_id']) ? (int)$_POST['dh_id'] : 0;
    if ($dh_id > 0) {
        mysqli_query($conn, "DELETE FROM vanchuyen WHERE dh_id = '$dh_id'");
        mysqli_query($conn, "DELETE FROM donhang_chitiet WHERE dh_id = '$dh_id'");
        mysqli_query($conn, "DELETE FROM donhang WHERE dh_id = '$dh_id'");
    }
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$trangthai_filter = isset($_GET['trangthai']) ? $_GET['trangthai'] : '';
$ngay_tu = isset($_GET['ngay_tu']) ? $_GET['ngay_tu'] : '';
$ngay_den = isset($_GET['ngay_den']) ? $_GET['ngay_den'] : '';

$where = " WHERE 1 ";
if ($q !== '') {
    $q_esc = mysqli_real_escape_string($conn, $q);
    $where .= " AND (donhang.dh_id LIKE '%$q_esc%' OR CONCAT(login_user.user_lastname, ' ', login_user.user_firstname) LIKE '%$q_esc%')";
}
if (in_array($trangthai_filter, $valid_statuses)) {
    $trangthai_esc = mysqli_real_escape_string($conn, $trangthai_filter);
    $where .= " AND donhang.dh_trangthai = '$trangthai_esc'";
}
if ($ngay_tu !== '') {
    $ngay_tu_esc = mysqli_real_escape_string($conn, $ngay_tu . ' 00:00:00');
    $where .= " AND donhang.dh_ngaytao >= '$ngay_tu_esc'";
}
if ($ngay_den !== '') {
    $ngay_den_esc = mysqli_real_escape_string($conn, $ngay_den . ' 23:59:59');
    $where .= " AND donhang.dh_ngaytao <= '$ngay_den_esc'";
}

$sql = "SELECT 
            donhang.dh_id, 
            donhang.dh_ngaytao, 
            donhang.dh_tongtien, 
            donhang.dh_trangthai, 
            login_user.user_firstname, 
            login_user.user_lastname
        FROM donhang
        INNER JOIN login_user ON donhang.user_id = login_user.user_id
        $where
        ORDER BY donhang.dh_id DESC";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $hoten = $row['user_lastname'] . " " . $row['user_firstname'];
        $tongtien = number_format($row['dh_tongtien'], 0, ',', '.') . "₫";
        $trangthai = $row['dh_trangthai'];

        $badgeClass = 'badge-cho';
        if ($trangthai == 'Da_thanh_toan') {
            $badgeClass = 'badge-paid';
        } else if ($trangthai == 'Thanhtoan_Thatbai') {
            $badgeClass = 'badge-fail';
        } else if ($trangthai == 'Dang_giao') {
            $badgeClass = 'badge-ship';
        } else if ($trangthai == 'Da_giao') {
            $badgeClass = 'badge-done';
        } else if ($trangthai == 'Da_huy') {
            $badgeClass = 'badge-cancel';
        }

        $trangthaiLabel = $trangthai;
        if ($trangthai == 'Cho_xac_nhan') {
            $trangthaiLabel = 'Chờ xác nhận';
        } else if ($trangthai == 'Da_thanh_toan') {
            $trangthaiLabel = 'Đã thanh toán';
        } else if ($trangthai == 'Thanhtoan_Thatbai') {
            $trangthaiLabel = 'Thanh toán thất bại';
        } else if ($trangthai == 'Dang_giao') {
            $trangthaiLabel = 'Đang giao';
        } else if ($trangthai == 'Da_giao') {
            $trangthaiLabel = 'Đã giao';
        } else if ($trangthai == 'Da_huy') {
            $trangthaiLabel = 'Đã hủy';
        }

        echo '<tr>
                <td>' . $row['dh_id'] . '</td>
                <td>' . $hoten . '</td>
                <td>' . $row['dh_ngaytao'] . '</td>
                <td>' . $tongtien . '</td>
                <td>
                  <span class="status-badge ' . $badgeClass . '">' . $trangthaiLabel . '</span>
                  <form method="POST" class="status-form">
                    <input type="hidden" name="dh_id" value="' . $row['dh_id'] . '">
                    <select name="trangthai">
                      <option value="Cho_xac_nhan"' . ($trangthai == 'Cho_xac_nhan' ? ' selected' : '') . '>Chờ xác nhận</option>
                      <option value="Da_thanh_toan"' . ($trangthai == 'Da_thanh_toan' ? ' selected' : '') . '>Đã thanh toán</option>
                      <option value="Thanhtoan_Thatbai"' . ($trangthai == 'Thanhtoan_Thatbai' ? ' selected' : '') . '>Thanh toán thất bại</option>
                      <option value="Dang_giao"' . ($trangthai == 'Dang_giao' ? ' selected' : '') . '>Đang giao</option>
                      <option value="Da_giao"' . ($trangthai == 'Da_giao' ? ' selected' : '') . '>Đã giao</option>
                      <option value="Da_huy"' . ($trangthai == 'Da_huy' ? ' selected' : '') . '>Đã hủy</option>
                    </select>
                    <button type="submit" name="update_status" class="update-btn">Cập nhật</button>
                  </form>
                </td>
                <td>
                   <div style="display: inline-flex; gap: 5px;">
                        <form method="POST" onsubmit="return confirm(\'Bạn có chắc chắn muốn xóa đơn này không?\');">
                            <input type="hidden" name="dh_id" value="' . $row['dh_id'] . '">
                            <button type="submit" name="delete_order" class="delete-btn">Xóa</button>
                        </form>
                        <form method="GET" action="Admin_xem_donhang.php" class="btn-inline-form">
                            <input type="hidden" name="dh_id" value="' . $row['dh_id'] . '">
                            <button type="submit" class="btn-detail">📝 Xử lý</button>
                        </form>
                    </div>
              </tr>';
    }
} else {
    echo "<tr><td colspan='6'>Không có đơn hàng nào.</td></tr>";
}

mysqli_close($conn);
?>



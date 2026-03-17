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
mysqli_set_charset($conn, 'utf8');

$ngay_tu = isset($_GET['ngay_tu']) ? $_GET['ngay_tu'] : '';
$ngay_den = isset($_GET['ngay_den']) ? $_GET['ngay_den'] : '';
$trangthai = isset($_GET['trangthai']) ? $_GET['trangthai'] : '';

$allowed_status = array('Cho_xac_nhan', 'Da_thanh_toan', 'Thanhtoan_Thatbai', 'Dang_giao', 'Da_giao', 'Da_huy');

$condition = "WHERE 1";

if ($ngay_tu !== '') {
    $ngay_tu_esc = mysqli_real_escape_string($conn, $ngay_tu . " 00:00:00");
    $condition .= " AND donhang.dh_ngaytao >= '$ngay_tu_esc'";
}
if ($ngay_den !== '') {
    $ngay_den_esc = mysqli_real_escape_string($conn, $ngay_den . " 23:59:59");
    $condition .= " AND donhang.dh_ngaytao <= '$ngay_den_esc'";
}

if (in_array($trangthai, $allowed_status)) {
    $trangthai_esc = mysqli_real_escape_string($conn, $trangthai);
    $condition .= " AND donhang.dh_trangthai = '$trangthai_esc'";
}

$sql_thongke = "SELECT
    COUNT(*) AS tong_don,
    COALESCE(SUM(donhang.dh_tongtien), 0) AS tong_tien,
    COALESCE(AVG(donhang.dh_tongtien), 0) AS gia_tri_tb,
    SUM(CASE WHEN donhang.dh_trangthai = 'Cho_xac_nhan' THEN 1 ELSE 0 END) AS cho_xac_nhan,
    SUM(CASE WHEN donhang.dh_trangthai = 'Da_thanh_toan' THEN 1 ELSE 0 END) AS da_thanh_toan,
    SUM(CASE WHEN donhang.dh_trangthai = 'Dang_giao' THEN 1 ELSE 0 END) AS dang_giao,
    SUM(CASE WHEN donhang.dh_trangthai = 'Da_giao' THEN 1 ELSE 0 END) AS da_giao,
    SUM(CASE WHEN donhang.dh_trangthai = 'Da_huy' THEN 1 ELSE 0 END) AS da_huy,
    SUM(CASE WHEN donhang.dh_trangthai = 'Thanhtoan_Thatbai' THEN 1 ELSE 0 END) AS tt_thatbai
FROM donhang $condition";
$thongke = mysqli_fetch_assoc(mysqli_query($conn, $sql_thongke));

$sql_trangthai = "SELECT donhang.dh_trangthai, COUNT(*) AS so_don, COALESCE(SUM(donhang.dh_tongtien), 0) AS doanh_thu
FROM donhang
$condition
GROUP BY donhang.dh_trangthai
ORDER BY so_don DESC";
$result_trangthai = mysqli_query($conn, $sql_trangthai);

$sql_doanhthu_theongay = "SELECT DATE(donhang.dh_ngaytao) AS ngay,
    COUNT(*) AS so_don,
    COALESCE(SUM(donhang.dh_tongtien), 0) AS doanh_thu
FROM donhang
$condition
GROUP BY DATE(donhang.dh_ngaytao)
ORDER BY ngay DESC
LIMIT 15";
$result_doanhthu_theongay = mysqli_query($conn, $sql_doanhthu_theongay);

$sql_banchay = "
SELECT dhct_tensp, SUM(dhct_soluong) AS tong_so_luong
FROM donhang_chitiet
JOIN donhang ON donhang.dh_id = donhang_chitiet.dh_id
$condition
GROUP BY dhct_tensp
ORDER BY tong_so_luong DESC
LIMIT 5";
$result_banchay = mysqli_query($conn, $sql_banchay);

$sql_khachhang = "SELECT CONCAT(login_user.user_lastname, ' ', login_user.user_firstname) AS ten_khach,
    COUNT(*) AS so_don,
    COALESCE(SUM(donhang.dh_tongtien), 0) AS tong_mua
FROM donhang
JOIN login_user ON login_user.user_id = donhang.user_id
$condition
GROUP BY donhang.user_id, login_user.user_lastname, login_user.user_firstname
ORDER BY tong_mua DESC
LIMIT 5";
$result_khachhang = mysqli_query($conn, $sql_khachhang);
?>


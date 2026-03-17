<?php
if (session_id() == '') {
  session_start();
}
if (!isset($_SESSION['admin_email']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  echo '<meta http-equiv="refresh" content="0;url=../index.php">';
  exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Xử Lý Đơn Hàng</title>
  <link rel="stylesheet" href="../../CSS/ad_qldonhang.css">
</head>
<body>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h2 style="margin: 0;">TRANG XỬ LÝ ĐƠN HÀNG</h2>
  <a href="javascript:history.back()" style="padding: 8px 16px; background-color: transparent; color: #6D4C41; text-decoration: none; font-weight: bold; border: 2px solid #6D4C41; border-radius: 5px;">
    <span style="margin-right: 6px;">&#8592;</span>Trở lại
  </a>
</div>

<?php
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
$trangthai = isset($_GET['trangthai']) ? htmlspecialchars($_GET['trangthai']) : '';
$ngay_tu = isset($_GET['ngay_tu']) ? htmlspecialchars($_GET['ngay_tu']) : '';
$ngay_den = isset($_GET['ngay_den']) ? htmlspecialchars($_GET['ngay_den']) : '';
?>

<form method="GET" class="filter-form">
  <input type="text" name="q" placeholder="Tìm theo mã đơn / tên khách" value="<?php echo $q; ?>">
  <select name="trangthai">
    <option value="">Tất cả trạng thái</option>
    <option value="Cho_xac_nhan" <?php if ($trangthai === 'Cho_xac_nhan') echo 'selected'; ?>>Chờ xác nhận</option>
    <option value="Da_thanh_toan" <?php if ($trangthai === 'Da_thanh_toan') echo 'selected'; ?>>Đã thanh toán</option>
    <option value="Thanhtoan_Thatbai" <?php if ($trangthai === 'Thanhtoan_Thatbai') echo 'selected'; ?>>Thanh toán thất bại</option>
    <option value="Dang_giao" <?php if ($trangthai === 'Dang_giao') echo 'selected'; ?>>Đang giao</option>
    <option value="Da_giao" <?php if ($trangthai === 'Da_giao') echo 'selected'; ?>>Đã giao</option>
    <option value="Da_huy" <?php if ($trangthai === 'Da_huy') echo 'selected'; ?>>Đã hủy</option>
  </select>
  <input type="date" name="ngay_tu" value="<?php echo $ngay_tu; ?>">
  <input type="date" name="ngay_den" value="<?php echo $ngay_den; ?>">
  <button type="submit" class="update-btn">Lọc</button>
  <a href="ManageOrders.php" class="btn-reset">Bỏ lọc</a>
</form>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Người đặt</th>
      <th>Ngày đặt</th>
      <th>Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php include '../QLSP/Quanlydonhang.php'; ?>
  </tbody>
</table>

</body>
</html>


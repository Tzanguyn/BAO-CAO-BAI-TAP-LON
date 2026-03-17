<?php
if (session_id() == '') {
    session_start();
}
if (!isset($_SESSION['admin_email']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo '<meta http-equiv="refresh" content="0;url=../index.php">';
    exit();
}
include '../QLSP/Thongkedonhang.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê đơn hàng</title>
    <link rel="stylesheet" href="../../CSS/ad_thongkee.css">
</head>
<body>
<div class="container">
    <h2>📊 THỐNG KÊ ĐƠN HÀNG</h2>

    <form method="GET" class="filter-form">
        <div>
            <label><strong>Từ ngày:</strong></label><br>
            <input type="date" name="ngay_tu" value="<?php echo $ngay_tu; ?>">
        </div>
        <div>
            <label><strong>Đến ngày:</strong></label><br>
            <input type="date" name="ngay_den" value="<?php echo $ngay_den; ?>">
        </div>
        <div>
            <label><strong>Trạng thái:</strong></label><br>
            <select name="trangthai">
                <option value="">Tất cả</option>
                <option value="Cho_xac_nhan" <?php if($trangthai == 'Cho_xac_nhan') echo 'selected'; ?>>Chờ xác nhận</option>
                <option value="Da_thanh_toan" <?php if($trangthai == 'Da_thanh_toan') echo 'selected'; ?>>Đã thanh toán</option>
                <option value="Thanhtoan_Thatbai" <?php if($trangthai == 'Thanhtoan_Thatbai') echo 'selected'; ?>>Thanh toán thất bại</option>
                <option value="Dang_giao" <?php if($trangthai == 'Dang_giao') echo 'selected'; ?>>Đang giao</option>
                <option value="Da_giao" <?php if($trangthai == 'Da_giao') echo 'selected'; ?>>Đã giao</option>
                <option value="Da_huy" <?php if($trangthai == 'Da_huy') echo 'selected'; ?>>Đã hủy</option>
            </select>
        </div>
        <div class="submit-btn">
            <button type="submit">🔍 Lọc</button>
        </div>
        <div class="submit-btn">
            <a href="Statistics.php" class="btn-reset">Bỏ lọc</a>
        </div>
    </form>

    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Tổng số đơn</p>
            <h3><?php echo (int)$thongke['tong_don']; ?></h3>
        </div>
        <div class="kpi-card">
            <p>Tổng doanh thu</p>
            <h3><?php echo number_format($thongke['tong_tien'], 0, ',', '.'); ?> ₫</h3>
        </div>
        <div class="kpi-card">
            <p>Giá trị đơn trung bình</p>
            <h3><?php echo number_format($thongke['gia_tri_tb'], 0, ',', '.'); ?> ₫</h3>
        </div>
        <div class="kpi-card">
            <p>Tỷ lệ giao thành công</p>
            <h3>
                <?php
                    $tyle = 0;
                    if ((int)$thongke['tong_don'] > 0) {
                        $tyle = ((int)$thongke['da_giao'] / (int)$thongke['tong_don']) * 100;
                    }
                    echo number_format($tyle, 1, ',', '.');
                ?>%
            </h3>
        </div>
    </div>

    <div class="summary">
        <p><strong>Đơn chờ xác nhận:</strong> <?php echo (int)$thongke['cho_xac_nhan']; ?></p>
        <p><strong>Đơn đã thanh toán:</strong> <?php echo (int)$thongke['da_thanh_toan']; ?></p>
        <p><strong>Đơn đang giao:</strong> <?php echo (int)$thongke['dang_giao']; ?></p>
        <p><strong>Đơn đã giao:</strong> <?php echo (int)$thongke['da_giao']; ?></p>
        <p><strong>Đơn hủy:</strong> <?php echo (int)$thongke['da_huy']; ?></p>
        <p><strong>Thanh toán thất bại:</strong> <?php echo (int)$thongke['tt_thatbai']; ?></p>
    </div>

    <h3>📌 Cơ cấu đơn theo trạng thái</h3>
    <table>
        <thead>
            <tr>
                <th>Trạng thái</th>
                <th>Số đơn</th>
                <th>Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_trangthai && mysqli_num_rows($result_trangthai) > 0) {
                while ($row = mysqli_fetch_assoc($result_trangthai)) { ?>
                    <tr>
                        <td><?php echo $row['dh_trangthai']; ?></td>
                        <td><?php echo (int)$row['so_don']; ?></td>
                        <td><?php echo number_format($row['doanh_thu'], 0, ',', '.'); ?> ₫</td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="3">Không có dữ liệu</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <h3>📅 Doanh thu 15 ngày gần nhất (theo dữ liệu lọc)</h3>
    <table>
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Số đơn</th>
                <th>Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_doanhthu_theongay && mysqli_num_rows($result_doanhthu_theongay) > 0) {
                while ($row = mysqli_fetch_assoc($result_doanhthu_theongay)) { ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($row['ngay'])); ?></td>
                        <td><?php echo (int)$row['so_don']; ?></td>
                        <td><?php echo number_format($row['doanh_thu'], 0, ',', '.'); ?> ₫</td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="3">Không có dữ liệu</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <h3>🔥 Top 5 sản phẩm bán chạy</h3>
    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng đã bán</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_banchay && mysqli_num_rows($result_banchay) > 0) {
                while ($row = mysqli_fetch_assoc($result_banchay)) { ?>
                    <tr>
                        <td><?php echo $row['dhct_tensp']; ?></td>
                        <td><?php echo (int)$row['tong_so_luong']; ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="2">Không có dữ liệu</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <h3>👤 Top 5 khách hàng mua nhiều</h3>
    <table>
        <thead>
            <tr>
                <th>Khách hàng</th>
                <th>Số đơn</th>
                <th>Tổng giá trị mua</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_khachhang && mysqli_num_rows($result_khachhang) > 0) {
                while ($row = mysqli_fetch_assoc($result_khachhang)) { ?>
                    <tr>
                        <td><?php echo $row['ten_khach']; ?></td>
                        <td><?php echo (int)$row['so_don']; ?></td>
                        <td><?php echo number_format($row['tong_mua'], 0, ',', '.'); ?> ₫</td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="3">Không có dữ liệu</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="back">
        <a href="../Admin.php">
            <button>🔙 Trở về trang quản lý</button>
        </a>
    </div>
</div>
</body>
</html>

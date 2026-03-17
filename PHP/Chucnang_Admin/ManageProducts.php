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
    die("Khong the ket noi CSDL: " . mysqli_connect_error());
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    $sp_ten = isset($_POST['sp_ten']) ? mysqli_real_escape_string($conn, trim($_POST['sp_ten'])) : '';
    $sp_gia = isset($_POST['sp_gia']) ? (float)$_POST['sp_gia'] : 0;
    $sp_thuoctinh = isset($_POST['sp_thuoctinh']) ? mysqli_real_escape_string($conn, trim($_POST['sp_thuoctinh'])) : '';
    $dm_iddanhmuc = isset($_POST['dm_iddanhmuc']) ? (int)$_POST['dm_iddanhmuc'] : 0;
    $dmc_idcon = isset($_POST['dmc_idcon']) ? (int)$_POST['dmc_idcon'] : 0;

    $sp_anh1 = isset($_POST['sp_anh1']) ? mysqli_real_escape_string($conn, trim($_POST['sp_anh1'])) : '';
    $sp_anh2 = isset($_POST['sp_anh2']) ? mysqli_real_escape_string($conn, trim($_POST['sp_anh2'])) : '';

    $ct_motangan = isset($_POST['ct_motangan']) ? mysqli_real_escape_string($conn, trim($_POST['ct_motangan'])) : '';
    $ct_motachitiet = isset($_POST['ct_motachitiet']) ? mysqli_real_escape_string($conn, trim($_POST['ct_motachitiet'])) : '';
    $ct_kichthuoc = isset($_POST['ct_kichthuoc']) ? mysqli_real_escape_string($conn, trim($_POST['ct_kichthuoc'])) : '';
    $ct_xuatxu = isset($_POST['ct_xuatxu']) ? mysqli_real_escape_string($conn, trim($_POST['ct_xuatxu'])) : '';
    $ct_album1 = isset($_POST['ct_album1']) ? mysqli_real_escape_string($conn, trim($_POST['ct_album1'])) : '';
    $ct_album2 = isset($_POST['ct_album2']) ? mysqli_real_escape_string($conn, trim($_POST['ct_album2'])) : '';
    $ct_album3 = isset($_POST['ct_album3']) ? mysqli_real_escape_string($conn, trim($_POST['ct_album3'])) : '';

    if ($action === 'create' || $action === 'update') {
        if ($sp_ten === '' || $sp_gia <= 0 || $dm_iddanhmuc <= 0 || $dmc_idcon <= 0 || $sp_anh1 === '') {
            $message = "Vui lòng nhập đầy đủ thông tin bắt buộc của sản phẩm.";
        } else {
            if ($action === 'create') {
                $sql_sp = "INSERT INTO sanpham (dmc_idcon, sp_ten, sp_gia, sp_anh1, sp_anh2, sp_thuoctinh, dm_iddanhmuc) VALUES ('$dmc_idcon', '$sp_ten', '$sp_gia', '$sp_anh1', '$sp_anh2', '$sp_thuoctinh', '$dm_iddanhmuc')";
                if (mysqli_query($conn, $sql_sp)) {
                    $sp_id_moi = mysqli_insert_id($conn);
                    $sql_ct = "INSERT INTO sanpham_chitiet (sp_id, ct_motachitiet, ct_danhgia, ct_motangan, ct_luotdanhgia, ct_kichthuoc, ct_album1, ct_album2, ct_album3, ct_xuatxu) VALUES ('$sp_id_moi', '$ct_motachitiet', '', '$ct_motangan', 0, '$ct_kichthuoc', '$ct_album1', '$ct_album2', '$ct_album3', '$ct_xuatxu')";
                    if (mysqli_query($conn, $sql_ct)) {
                        $message = "Đăng sản phẩm thành công.";
                    } else {
                        $message = "Da them sanpham nhung them chitiet that bai: " . mysqli_error($conn);
                    }
                } else {
                    $message = "Đăng sản phẩm thất bại: " . mysqli_error($conn);
                }
            } else {
                $sp_id = isset($_POST['sp_id']) ? (int)$_POST['sp_id'] : 0;
                if ($sp_id > 0) {
                    $sql_update_sp = "UPDATE sanpham SET dmc_idcon='$dmc_idcon', sp_ten='$sp_ten', sp_gia='$sp_gia', sp_anh1='$sp_anh1', sp_anh2='$sp_anh2', sp_thuoctinh='$sp_thuoctinh', dm_iddanhmuc='$dm_iddanhmuc' WHERE sp_id='$sp_id'";
                    $ok_sp = mysqli_query($conn, $sql_update_sp);

                    $sql_check_ct = "SELECT sp_id FROM sanpham_chitiet WHERE sp_id = '$sp_id' LIMIT 1";
                    $rs_check_ct = mysqli_query($conn, $sql_check_ct);

                    if ($rs_check_ct && mysqli_num_rows($rs_check_ct) > 0) {
                        $sql_update_ct = "UPDATE sanpham_chitiet SET ct_motachitiet='$ct_motachitiet', ct_motangan='$ct_motangan', ct_kichthuoc='$ct_kichthuoc', ct_album1='$ct_album1', ct_album2='$ct_album2', ct_album3='$ct_album3', ct_xuatxu='$ct_xuatxu' WHERE sp_id='$sp_id'";
                        $ok_ct = mysqli_query($conn, $sql_update_ct);
                    } else {
                        $sql_insert_ct = "INSERT INTO sanpham_chitiet (sp_id, ct_motachitiet, ct_danhgia, ct_motangan, ct_luotdanhgia, ct_kichthuoc, ct_album1, ct_album2, ct_album3, ct_xuatxu) VALUES ('$sp_id', '$ct_motachitiet', '', '$ct_motangan', 0, '$ct_kichthuoc', '$ct_album1', '$ct_album2', '$ct_album3', '$ct_xuatxu')";
                        $ok_ct = mysqli_query($conn, $sql_insert_ct);
                    }

                    if ($ok_sp && $ok_ct) {
                        $message = "Cập nhật sản phẩm thành công.";
                    } else {
                        $message = "Cập nhật sản phẩm thất bại: " . mysqli_error($conn);
                    }
                }
            }
        }
    }

    if ($action === 'delete') {
        $sp_id = isset($_POST['sp_id']) ? (int)$_POST['sp_id'] : 0;
        if ($sp_id > 0) {
            mysqli_query($conn, "DELETE FROM sanpham_chitiet WHERE sp_id = '$sp_id'");
            if (mysqli_query($conn, "DELETE FROM sanpham WHERE sp_id = '$sp_id'")) {
                $message = "Xóa sản phẩm thành công.";
            } else {
                $message = "Xóa sản phẩm thất bại: " . mysqli_error($conn);
            }
        }
    }
}

$editProduct = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $sql_edit = "SELECT sp.*, ct.ct_motangan, ct.ct_motachitiet, ct.ct_kichthuoc, ct.ct_xuatxu, ct.ct_album1, ct.ct_album2, ct.ct_album3 FROM sanpham sp LEFT JOIN sanpham_chitiet ct ON sp.sp_id = ct.sp_id WHERE sp.sp_id = '$editId' LIMIT 1";
    $rs_edit = mysqli_query($conn, $sql_edit);
    if ($rs_edit && mysqli_num_rows($rs_edit) > 0) {
        $editProduct = mysqli_fetch_assoc($rs_edit);
    }
}

$danhmucList = mysqli_query($conn, "SELECT * FROM danhmuc ORDER BY dm_ten ASC");
$danhmucconList = mysqli_query($conn, "SELECT * FROM danhmuccon ORDER BY dmc_tencon ASC");

$rsProducts = mysqli_query($conn, "SELECT sp.sp_id, sp.sp_ten, sp.sp_gia, sp.sp_anh1, sp.sp_thuoctinh, dm.dm_ten, dmc.dmc_tencon FROM sanpham sp LEFT JOIN danhmuc dm ON sp.dm_iddanhmuc = dm.dm_iddanhmuc LEFT JOIN danhmuccon dmc ON sp.dmc_idcon = dmc.dmc_idcon ORDER BY sp.sp_id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản Lý Post Sản Phẩm</title>
  <link rel="stylesheet" href="../../CSS/ad_themsp.css">
</head>
<body>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h2 style="margin: 0;">POST SẢN PHẨM</h2>
  <a href="javascript:history.back()" style="padding: 8px 16px; background-color: transparent; color: #6D4C41; text-decoration: none; font-weight: bold; border: 2px solid #6D4C41; border-radius: 5px;">
    <span style="margin-right: 6px;">&#8592;</span>Trở lại
  </a>
</div>

<?php if ($message !== ""): ?>
  <div style="padding: 10px 14px; margin-bottom: 16px; border-radius: 6px; background: #f3ece9; color: #5d4037; border: 1px solid #d7ccc8;">
    <?php echo htmlspecialchars($message); ?>
  </div>
<?php endif; ?>

<form method="POST" style="margin-bottom: 24px;">
  <h3><?php echo $editProduct ? 'Cập Nhật Post Sản Phẩm' : 'Đăng Sản Phẩm Mới'; ?></h3>
  <input type="hidden" name="action" value="<?php echo $editProduct ? 'update' : 'create'; ?>">
  <?php if ($editProduct): ?>
    <input type="hidden" name="sp_id" value="<?php echo (int)$editProduct['sp_id']; ?>">
  <?php endif; ?>

  <div class="form-group">
    <input type="text" name="sp_ten" placeholder="Tên sản phẩm" required value="<?php echo $editProduct ? htmlspecialchars($editProduct['sp_ten']) : ''; ?>">
    <input type="number" step="0.01" name="sp_gia" placeholder="Gia (VND)" required value="<?php echo $editProduct ? htmlspecialchars($editProduct['sp_gia']) : ''; ?>">
    <input type="text" name="sp_thuoctinh" placeholder="Thuộc tính (VD: mới, hot)" value="<?php echo $editProduct ? htmlspecialchars($editProduct['sp_thuoctinh']) : ''; ?>">
  </div>

  <div class="form-group">
    <select name="dm_iddanhmuc" required>
      <option value="">Chọn danh mục</option>
      <?php if ($danhmucList): while ($row = mysqli_fetch_assoc($danhmucList)): ?>
        <option value="<?php echo (int)$row['dm_iddanhmuc']; ?>" <?php echo ($editProduct && (int)$editProduct['dm_iddanhmuc'] === (int)$row['dm_iddanhmuc']) ? 'selected' : ''; ?>>
          <?php echo htmlspecialchars($row['dm_ten']); ?>
        </option>
      <?php endwhile; endif; ?>
    </select>

    <select name="dmc_idcon" required>
      <option value="">Chọn danh mục con</option>
      <?php if ($danhmucconList): while ($row = mysqli_fetch_assoc($danhmucconList)): ?>
        <option value="<?php echo (int)$row['dmc_idcon']; ?>" <?php echo ($editProduct && (int)$editProduct['dmc_idcon'] === (int)$row['dmc_idcon']) ? 'selected' : ''; ?>>
          <?php echo htmlspecialchars($row['dmc_tencon']); ?>
        </option>
      <?php endwhile; endif; ?>
    </select>
  </div>

  <div class="form-group column">
    <input type="text" name="sp_anh1" placeholder="Ảnh chính 1" required value="<?php echo $editProduct ? htmlspecialchars($editProduct['sp_anh1']) : ''; ?>">
    <input type="text" name="sp_anh2" placeholder="Ảnh chính 2" value="<?php echo $editProduct ? htmlspecialchars($editProduct['sp_anh2']) : ''; ?>">
    <input type="text" name="ct_album1" placeholder="Ảnh chi tiết 1" value="<?php echo $editProduct ? htmlspecialchars($editProduct['ct_album1']) : ''; ?>">
    <input type="text" name="ct_album2" placeholder="Ảnh chi tiết 2" value="<?php echo $editProduct ? htmlspecialchars($editProduct['ct_album2']) : ''; ?>">
    <input type="text" name="ct_album3" placeholder="Ảnh chi tiết 3" value="<?php echo $editProduct ? htmlspecialchars($editProduct['ct_album3']) : ''; ?>">
  </div>

  <div class="form-group">
    <textarea name="ct_motangan" placeholder="Mô tả ngắn"><?php echo $editProduct ? htmlspecialchars($editProduct['ct_motangan']) : ''; ?></textarea>
    <textarea name="ct_motachitiet" placeholder="Mô tả chi tiết"><?php echo $editProduct ? htmlspecialchars($editProduct['ct_motachitiet']) : ''; ?></textarea>
    <textarea name="ct_kichthuoc" placeholder="Phiên bản bộ nhớ (VD: 128GB, 256GB)"><?php echo $editProduct ? htmlspecialchars($editProduct['ct_kichthuoc']) : ''; ?></textarea>
  </div>

  <div class="form-group">
    <input type="text" name="ct_xuatxu" placeholder="Xuất xứ" value="<?php echo $editProduct ? htmlspecialchars($editProduct['ct_xuatxu']) : ''; ?>">
  </div>

  <button type="submit"><?php echo $editProduct ? 'Lưu cập nhật' : 'Đăng sản phẩm'; ?></button>
  <?php if ($editProduct): ?>
    <a href="ManageProducts.php" style="margin-left: 10px; text-decoration: none; color: #6D4C41;">Huy sua</a>
  <?php endif; ?>
</form>

<h3 style="margin: 12px 0;">Danh Sách Sản Phẩm Đã Đăng</h3>
<table style="width: 100%; border-collapse: collapse; background: #fff;">
  <thead>
    <tr>
      <th style="border: 1px solid #ddd; padding: 10px;">ID</th>
      <th style="border: 1px solid #ddd; padding: 10px;">Sản phẩm</th>
      <th style="border: 1px solid #ddd; padding: 10px;">Danh mục</th>
      <th style="border: 1px solid #ddd; padding: 10px;">Gia</th>
      <th style="border: 1px solid #ddd; padding: 10px;">Anh</th>
      <th style="border: 1px solid #ddd; padding: 10px;">Thao tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($rsProducts && mysqli_num_rows($rsProducts) > 0): ?>
      <?php while ($sp = mysqli_fetch_assoc($rsProducts)): ?>
        <tr>
          <td style="border: 1px solid #ddd; padding: 10px;"><?php echo (int)$sp['sp_id']; ?></td>
          <td style="border: 1px solid #ddd; padding: 10px;"><?php echo htmlspecialchars($sp['sp_ten']); ?><br><small><?php echo htmlspecialchars($sp['sp_thuoctinh']); ?></small></td>
          <td style="border: 1px solid #ddd; padding: 10px;"><?php echo htmlspecialchars($sp['dm_ten']); ?><br><small><?php echo htmlspecialchars($sp['dmc_tencon']); ?></small></td>
          <td style="border: 1px solid #ddd; padding: 10px;"><?php echo number_format($sp['sp_gia'], 0, ',', '.'); ?> VND</td>
          <td style="border: 1px solid #ddd; padding: 10px;"><img src="<?php echo htmlspecialchars($sp['sp_anh1']); ?>" alt="" style="width: 60px; height: 60px; object-fit: cover;"></td>
          <td style="border: 1px solid #ddd; padding: 10px; white-space: nowrap;">
            <a href="ManageProducts.php?edit=<?php echo (int)$sp['sp_id']; ?>" style="margin-right: 8px;">Sửa</a>
            <form method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="sp_id" value="<?php echo (int)$sp['sp_id']; ?>">
              <button type="submit" style="border: none; background: #d84315; color: #fff; padding: 6px 10px; border-radius: 4px;">Xóa</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" style="border: 1px solid #ddd; padding: 10px; text-align: center;">Chưa có sản phẩm nào.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
<?php mysqli_close($conn); ?>



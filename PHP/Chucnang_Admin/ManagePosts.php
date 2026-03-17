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

    if ($action === 'create' || $action === 'update') {
        $bv_tieude = mysqli_real_escape_string($conn, trim($_POST['bv_tieude']));
        $bv_mota_ngan = mysqli_real_escape_string($conn, trim($_POST['bv_mota_ngan']));
        $bv_noidung = mysqli_real_escape_string($conn, trim($_POST['bv_noidung']));
        $bv_anh = mysqli_real_escape_string($conn, trim($_POST['bv_anh']));
        $bv_tacgia = mysqli_real_escape_string($conn, trim($_POST['bv_tacgia']));
        $bv_trangthai = ($_POST['bv_trangthai'] === 'an') ? 'an' : 'hien';

        if ($bv_tieude === '' || $bv_mota_ngan === '' || $bv_noidung === '' || $bv_anh === '' || $bv_tacgia === '') {
            $message = "Vui lòng nhập đầy đủ thông tin bài viết.";
        } else {
            if ($action === 'create') {
                $sql = "INSERT INTO baiviet (bv_tieude, bv_mota_ngan, bv_noidung, bv_anh, bv_tacgia, bv_trangthai, bv_ngaytao, bv_ngaycapnhat)
                        VALUES ('$bv_tieude', '$bv_mota_ngan', '$bv_noidung', '$bv_anh', '$bv_tacgia', '$bv_trangthai', NOW(), NOW())";
                if (mysqli_query($conn, $sql)) {
                    $message = "Thêm bài viết thành công.";
                } else {
                    $message = "Thêm bài viết thất bại: " . mysqli_error($conn);
                }
            } else {
                $bv_id = (int)$_POST['bv_id'];
                $sql = "UPDATE baiviet
                        SET bv_tieude='$bv_tieude',
                            bv_mota_ngan='$bv_mota_ngan',
                            bv_noidung='$bv_noidung',
                            bv_anh='$bv_anh',
                            bv_tacgia='$bv_tacgia',
                            bv_trangthai='$bv_trangthai',
                            bv_ngaycapnhat=NOW()
                        WHERE bv_id=$bv_id";
                if (mysqli_query($conn, $sql)) {
                    $message = "Cập nhật bài viết thành công.";
                } else {
                    $message = "Cập nhật bài viết thất bại: " . mysqli_error($conn);
                }
            }
        }
    }

    if ($action === 'delete') {
        $bv_id = (int)$_POST['bv_id'];
        $sql = "DELETE FROM baiviet WHERE bv_id=$bv_id";
        if (mysqli_query($conn, $sql)) {
            $message = "Xóa bài viết thành công.";
        } else {
            $message = "Xóa bài viết thất bại: " . mysqli_error($conn);
        }
    }
}

$editPost = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $rsEdit = mysqli_query($conn, "SELECT * FROM baiviet WHERE bv_id = $editId LIMIT 1");
    if ($rsEdit && mysqli_num_rows($rsEdit) > 0) {
        $editPost = mysqli_fetch_assoc($rsEdit);
    }
}

$rsPosts = mysqli_query($conn, "SELECT * FROM baiviet ORDER BY bv_ngaytao DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản Lý Bài Viết</title>
  <link rel="stylesheet" href="../../CSS/ad_themsp.css">
  <style>
    .post-action-buttons {
      display: flex;
      flex-direction: row;
      gap: 10px;
      align-items: center;
    }

    .post-edit-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 64px;
      padding: 7px 14px;
      border-radius: 8px;
      background: #3f51b5;
      color: #ffffff;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    .post-edit-link:hover {
      background: #2f3f94;
      color: #ffffff;
    }

    td .post-action-form {
      background: transparent !important;
      border: none !important;
      padding: 0 !important;
      margin: 0 !important;
      box-shadow: none !important;
      display: block !important;
    }

    td .post-action-form button {
      margin-top: 0 !important;
      min-width: 64px;
      padding: 7px 14px !important;
      border: 1px solid #d32f2f !important;
      border-radius: 8px;
      background: #ffffff !important;
      color: #d32f2f !important;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    td .post-action-form button:hover {
      background: #d32f2f !important;
      color: #ffffff !important;
    }
  </style>
</head>
<body>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h2 style="margin: 0;">POST BÀI VIẾT</h2>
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
  <h3><?php echo $editPost ? 'Cập Nhật Bài Viết' : 'Đăng Bài Viết Mới'; ?></h3>
  <input type="hidden" name="action" value="<?php echo $editPost ? 'update' : 'create'; ?>">
  <?php if ($editPost): ?>
    <input type="hidden" name="bv_id" value="<?php echo (int)$editPost['bv_id']; ?>">
  <?php endif; ?>

  <div class="form-group">
    <input type="text" name="bv_tieude" placeholder="Tiêu đề bài viết" required value="<?php echo $editPost ? htmlspecialchars($editPost['bv_tieude']) : ''; ?>">
    <input type="text" name="bv_tacgia" placeholder="Tác giả" required value="<?php echo $editPost ? htmlspecialchars($editPost['bv_tacgia']) : 'Admin'; ?>">
  </div>

  <div class="form-group">
    <input type="text" name="bv_anh" placeholder="URL ảnh bài viết" required value="<?php echo $editPost ? htmlspecialchars($editPost['bv_anh']) : 'https://placehold.co/800x500?text=Bai+viet+cong+nghe'; ?>">
    <select name="bv_trangthai" required>
      <option value="hien" <?php echo ($editPost && $editPost['bv_trangthai'] === 'hien') ? 'selected' : ''; ?>>Hiển thị</option>
      <option value="an" <?php echo ($editPost && $editPost['bv_trangthai'] === 'an') ? 'selected' : ''; ?>>Ẩn bài viết</option>
    </select>
  </div>

  <div class="form-group">
    <textarea name="bv_mota_ngan" placeholder="Mô tả ngắn" required><?php echo $editPost ? htmlspecialchars($editPost['bv_mota_ngan']) : ''; ?></textarea>
    <textarea name="bv_noidung" placeholder="Nội dung chi tiết" required><?php echo $editPost ? htmlspecialchars($editPost['bv_noidung']) : ''; ?></textarea>
  </div>

  <button type="submit"><?php echo $editPost ? 'Lưu cập nhật' : 'Đăng bài'; ?></button>
  <?php if ($editPost): ?>
    <a href="ManagePosts.php" style="margin-left: 12px; color: #6D4C41; text-decoration: none; font-weight: bold;">Hủy chỉnh sửa</a>
  <?php endif; ?>
</form>

<h3>DANH SÁCH BÀI VIẾT</h3>
<table style="width: 100%; border-collapse: collapse;">
  <tr style="background: #f5f5f5;">
    <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
    <th style="padding: 10px; border: 1px solid #ddd;">Tiêu đề</th>
    <th style="padding: 10px; border: 1px solid #ddd;">Tác giả</th>
    <th style="padding: 10px; border: 1px solid #ddd;">Trạng thái</th>
    <th style="padding: 10px; border: 1px solid #ddd;">Ngày tạo</th>
    <th style="padding: 10px; border: 1px solid #ddd;">Hành động</th>
  </tr>
  <?php if ($rsPosts && mysqli_num_rows($rsPosts) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($rsPosts)): ?>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo (int)$row['bv_id']; ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['bv_tieude']); ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['bv_tacgia']); ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['bv_trangthai']); ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['bv_ngaytao']); ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <div class="post-action-buttons">
            <a href="ManagePosts.php?edit=<?php echo (int)$row['bv_id']; ?>" class="post-edit-link">Sửa</a>
            <form method="POST" class="post-action-form" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="bv_id" value="<?php echo (int)$row['bv_id']; ?>">
              <button type="submit">Xóa</button>
            </form>
          </div>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr>
      <td colspan="6" style="padding: 12px; border: 1px solid #ddd; text-align: center;">Chưa có bài viết nào.</td>
    </tr>
  <?php endif; ?>
</table>

</body>
</html>
<?php mysqli_close($conn); ?>



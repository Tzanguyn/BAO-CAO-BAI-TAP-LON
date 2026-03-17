<?php
session_start();
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
include("../CLASS/Xuatttsanpham.php");
$p = new dulieu();

$conn = mysqli_connect("localhost", "root", "", "baitaplon");
if (!$conn) {
    die("Khong the ket noi CSDL: " . mysqli_connect_error());
}

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$postDetail = null;

if ($postId > 0) {
    $rsDetail = mysqli_query($conn, "SELECT * FROM baiviet WHERE bv_id = $postId AND bv_trangthai = 'hien' LIMIT 1");
    if ($rsDetail && mysqli_num_rows($rsDetail) > 0) {
        $postDetail = mysqli_fetch_assoc($rsDetail);
    }
}

$rsPosts = mysqli_query($conn, "SELECT * FROM baiviet WHERE bv_trangthai = 'hien' ORDER BY bv_ngaytao DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Công Nghệ - Smartphone Hub</title>
    <link rel="stylesheet" href="../CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/header.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/sanphamm.css">
    <script src="../JS/jquery-3.7.1.min.js"></script>
    <script src="../JS/bootstrap.bundle.min.js"></script>
    <script src="../JS/nav.js"></script>
</head>
<body>
<div class="container-header">
  <?php $p->linkheader(); ?>
  <div class="top-nap row">
    <div class="row">
      <div class="col-3 map pt-1">
        <div class="icon-map">
          <span><img src="https://i.postimg.cc/9F7XQPxp/OIG3-0j-Nk7-1.jpg" alt="" style="width: 20px;height: 20px; border-radius: 50%;"></span>
          <a href="About Us.php">&nbsp;Giới thiệu</a>
        </div>
      </div>
      <div class="col-6 logo mt-2 pt-1 justify-content-center d-flex">
        <?php
          $homeLink = "index.php";
          if ($id_user) {
            $homeLink .= "?id_user=" . $id_user;
          }
        ?>
        <h4 class="text-uppercase text-center fw-bold">
          <a href="<?php echo $homeLink; ?>" style="text-decoration: none;">smartphone hub</a>
        </h4>
      </div>
      <div class="col-3 d-flex justify-content-end pt-2"></div>
    </div>
    <div class="row">
      <div class="bottom-nap row col-12 d-flex justify-content-center">
        <ul>
          <li><a href="Category.php">Điện thoại</a></li>
          <li><a href="Category.php?id_chinh=6">Phụ kiện</a></li>
          <li><a href="Category.php">Khuyến mãi</a></li>
          <li><a href="Posts.php">Tin công nghệ</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="container py-5">
  <?php if ($postDetail): ?>
    <div class="row mb-3">
      <div class="col-12">
        <a href="Posts.php" style="text-decoration: none; color:#6f4f37;">&larr; Quay lại danh sách bài viết</a>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-12 col-lg-9">
        <h1 style="font-size: 2rem; color: #4f4f4f;"><?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($postDetail['bv_tieude'])); ?></h1>
        <p style="color:#777; margin-bottom: 20px;">Tác giả: <?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($postDetail['bv_tacgia'])); ?> | Ngày đăng: <?php echo htmlspecialchars($postDetail['bv_ngaytao']); ?></p>
        <img src="<?php echo htmlspecialchars($postDetail['bv_anh']); ?>" alt="<?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($postDetail['bv_tieude'])); ?>" style="width:100%; border-radius:8px; margin-bottom:16px;">
        <p style="font-size: 1.05rem; color:#555;"><strong><?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($postDetail['bv_mota_ngan'])); ?></strong></p>
        <div style="line-height: 1.7; color:#333;">
          <?php echo nl2br(htmlspecialchars($p->chuanHoaTiengVietHienThi($postDetail['bv_noidung']))); ?>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="row mb-4">
      <div class="col-12 text-center">
        <h1 style="font-size: 2rem; color: #4f4f4f;">TIN CÔNG NGHỆ VÀ BÀI VIẾT LIÊN QUAN</h1>
        <p style="color: #666;">Cập nhật thông tin smartphone mới, mẹo sử dụng và kinh nghiệm mua máy.</p>
      </div>
    </div>

    <div class="row g-4">
      <?php if ($rsPosts && mysqli_num_rows($rsPosts) > 0): ?>
        <?php while ($post = mysqli_fetch_assoc($rsPosts)): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
              <img src="<?php echo htmlspecialchars($post['bv_anh']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($post['bv_tieude'])); ?>">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($post['bv_tieude'])); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($p->chuanHoaTiengVietHienThi($post['bv_mota_ngan'])); ?></p>
                <a href="Posts.php?id=<?php echo (int)$post['bv_id']; ?>" class="btn btn-sm mt-auto" style="background:#6f4f37; color:white; width:fit-content;">Đọc tiếp</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <div style="padding: 16px; border: 1px solid #ddd; border-radius: 8px; color:#666;">Chưa có bài viết nào. Vui lòng thêm bài viết trong trang Admin.</div>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
<?php mysqli_close($conn); ?>






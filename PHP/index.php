<?php
session_start();
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
$isUserLoggedIn = isset($_SESSION['user_email']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user' && isset($_SESSION['id_user']);
?>
<?php
include("../CLASS/Xuatttsanpham.php");
$p = new dulieu(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smartphone Hub - Trang Chu</title>
    <link rel="stylesheet" href="../CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/header.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/modal_dk.css">
    <link rel="stylesheet" href="../CSS/modal_dn.css">
    <link rel="stylesheet" href="../CSS/sanphamm.css">
    <link rel="stylesheet" href="../CSS/modal_chi_tiet_san_pham.css">
    <link rel="stylesheet" href="../CSS/homee.css">
    <script src="../JS/jquery-3.7.1.min.js"></script>
    <script src="../JS/bootstrap.bundle.min.js"></script>
    <script src="../JS/nav.js"></script>
    <script src="../JS/table.js"></script>
    <script src="../JS/passwordToggle.js"></script>
    <script src="../JS/login.js"></script>
    <script src="../JS/createAccount.js"></script>
    <script src="../JS/modalSwitch.js"></script>
</head>
<body>
 <!-- header -->
 <div class="container-header">
  <?php
      $p->linkheader()
    ?>
    <div class="top-nap row">
      <div class="row">
        <div class="col-3 map pt-1">
          <div class="icon-map">
            <span><img src="https://i.postimg.cc/9F7XQPxp/OIG3-0j-Nk7-1.jpg" alt="" style="width: 20px;height: 20px; border-radius: 50%;"></span>
            <a href="../PHP/About Us.php">&nbsp;Giới thiệu</a>
          </div>
        </div>
        <div class="col-6 logo mt-2 pt-1 justify-content-center d-flex"  >
          <h4 class="text-uppercase text-center fw-bold">
            <?php
                $link = "index.php";
              if ($isUserLoggedIn) {
                    $link .= "?id_user=" . $id_user;
                }
              ?>
            <a href="<?php echo $link; ?>" style="text-decoration: none;">smartphone hub</a>
          </h4>
        </div>
        <div class=" col-3 icon d-flex justify-content-end pt-2" >
          <i class=" d-none d-md-inline">
            <a href="#" id="searchIcon">
              <img src="https://i.postimg.cc/jSYxwWmr/timkiem.png" alt="Tìm kiếm" id="timkiem" >
            </a>
          </i>
          <i>
            <?php
            if ($isUserLoggedIn) {
              $p->anhdaidien("SELECT * FROM login_user WHERE user_id = $id_user");
            } 
            else {
              echo '<a href="#"><img src="https://i.postimg.cc/kgNnxJPR/nutdangnhap.png" alt="Đăng nhập" id="nutdangnhap"></a>';
            }
            ?>
          </i>
          <i>
            <?php
                $links = "Bag.php";
              if ($isUserLoggedIn) {
                    $links .= "?id_user=".$id_user;
                }
                echo '<a href="'.$links.'"><img src="https://i.postimg.cc/pd2PCwPG/giohang.png" alt="Giỏ hàng" id="giohang"></a>';
            ?>
            
          </i>
        </div>
      </div>
      <div class="row">
        <div class="bottom-nap row col-12 d-flex justify-content-center">
          <ul>
            <li><a href="#">Điện thoại</a></li>
            <li><a href="#">Phụ kiện</a></li>
            <li><a href="#">Khuyến mãi</a></li>
            <li><a href="Posts.php">Tin công nghệ</a></li>
          </ul>
        </div>
      </div>
    </div>      
  </div>

<!-- nút tìm kiếm -->
<div id="searchTable" >
    <div class="row">
      <div class="col-12 d-flex justify-content-center "><input type="search" class="form-control" placeholder="Tìm kiếm..." aria-label="Tìm kiếm">
        <button type="button" class="btn-close pt-4 align-items-lg-start" data-bs-dismiss="modal" aria-label="Close"></button></div>
      
    </div>
</div>

<!-- nav màn hình to -->
<nav class="navbar navbar-expand-lg"  id="navbar-bottom">
  <div class="container-fluid">
    <div class="row">
      <div class="col-1 mx-3 custom-padding">
        <button class="navbar-toggler" type="button" data-bs-toggle="modal" data-bs-target="#navbarModal" aria-controls="navbarModal" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon "></span>
        </button>
      </div>
      <div class="col-6 custom-padding ">
        <div class="input-group d-block d-md-none" id="searchBar" style="flex-grow: 1; margin-top: 0;">
          <input type="search" class="form-control" placeholder="Tìm kiếm..." aria-label="Tìm kiếm" style="width: 520px; margin: 0;">
        </div>
      </div>
    </div>
    <div class="nav collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav m-auto mb-2 mb-lg-0"  >
        <?php
          $p->xuatdsdanhmuc ("select * from danhmuc ")               
        ?>
      </ul>
    </div>
  </div>
</nav>
<!-- Modal menu khi mở màn hình nhỏ -->

<div class="modal fade" id="navbarModal" tabindex="-1" aria-labelledby="navbarModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title mx-3" id="navbarModalLabel" style="color: #504f4f;" >MENU</h2>
        <button type="button" class="btn-close " data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="navbar-nav">
          <?php
            $p->xuatmenumannho ("select * from danhmuc ")               
          ?>
        </ul>
      </div>
    </div>
  </div>
</div>
  <!-- table đăng ký, đăng nhập -->
  <div id="loginTable" class="d-none">
    <div class="table-container" style="position: absolute; top: 50px; right: 0;">
      <h5 class="table-title" style="color: #504f4f;">XIN CHÀO</h5>
      <div class="row">
        <tr>
          <?php
            if ($isUserLoggedIn) {
              echo'<td><a href="../CLASS/logout.php" id="dangxuat">Đăng xuất</a></td>';
              ;
            } 
            else {
              echo '<td><a href="#" id="dangnhap">Đăng nhập</a></td>';
            }
          ?>
        </tr>
      </div>
      <div class="row">
        <tr>
          <td>
            <a href="#" id="dangky">TẠO TÀI KHOẢN</a>
            <p style="font-size: 9px;">Thành viên nhận ưu đãi VIP và quyền truy cập sớm sản phẩm mới</p>
          </td>
        </tr>
      </div>
    </div>
  </div>
  <!-- modal đăng ký -->
  <div class="row">
    <div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="ModalFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content" id="register-modal-content">
            <div class="modal-body" id="register-modal-body">
                <button type="button" class="btn-close " id="dong_dk" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="myform bg-white">
                    <h1 class="text-center text-uppercase ">trở thành thành viên</h1>
                    <div class="bullet-container">
                        <div class="bullet-item">
                            <div class="buller-point"></div>
                            <div class="post-header-text">Theo dõi đơn hàng và bảo hành</div>
                        </div>
                        <div class="bullet-item">
                            <div class="buller-point"></div>
                            <div class="post-header-text">Nhận ưu đãi flash sale mỗi ngày</div>
                        </div>
                        <div class="bullet-item">
                            <div class="buller-point"></div>
                            <div class="post-header-text">Cập nhật sớm các mẫu smartphone mới</div>
                        </div>
                    </div>
  
                    <form id="registerForm">
                      <div class="mb-3 mt-5">
                          <label for="exampleInputFirstName" class="form-label">Tên</label>
                          <input type="text" class="form-control" id="exampleInputFirstName" name="exampleInputFirstName" aria-describedby="firstNameError">
                          <span id="firstNameError" class="error-message" style="color: red;"></span>
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputLastName" class="form-label">Họ</label>
                          <input type="text" class="form-control" id="exampleInputLastName" name="exampleInputLastName" aria-describedby="lastNameError">
                          <span id="lastNameError" class="error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputEmail" class="form-label">Địa chỉ email</label>
                          <input type="email" class="form-control" id="exampleInputEmail" name="exampleInputEmail" aria-describedby="emailError">
                          <span id="emailError" class="error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputPassword" class="form-label">Mật khẩu</label>
                          <input type="password" class="form-control" id="exampleInputPassword" name="exampleInputPassword" aria-describedby="passwordError">
                          <span id="passwordError" class="error-message" style="color: red;"></span> 
                          <span onclick="togglePassword('exampleInputPassword', 'togglePasswordIcon')" class="eye-icon1" style="cursor: pointer;">
                              <img src="https://i.postimg.cc/1X6pBnHZ/eyeOpen.png" id="togglePasswordIcon" alt="Toggle Password">
                          </span>
                      </div>
                      <button type="submit" class="btn mt-4 disabled" id="createAccountBtn" >TẠO TÀI KHOẢN</button>
                      <p class="p_modal" style="font-size: 15px;">Đã có tài khoản?<a href="#" class="modal_link_login">Đăng nhập</a></p>
                      <p class="status-message" id="statusMessage" style="font-size: 15px;"></p>
                  </form>
                </div>
            </div>
          </div>
        </div>
    </div>
  </div>
  <!-- modal đăng nhập -->   
  <div class="row">    
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="ModalFormLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="register-modal-content">
          <div class="modal-body" id="register-modal-body">
              <button type="button" class="btn-close" id="dong_dn" data-bs-dismiss="modal" aria-label="Close"></button>
              <div class="myform bg-white">
                  <h1 class="text-center text-uppercase">Chào mừng quay lại</h1>
                  <form id="loginForm">
                      <div class="mb-3 mt-5">
                          <label for="exampleInputEmail1" class="form-label">Địa chỉ email</label>
                          <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="exampleInputEmail1" required>
                          <span id="emailError" class="text-danger error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3">
                          <label for="exampleInputPassword1" class="form-label">Mật khẩu</label>
                          <input type="password" class="form-control" id="exampleInputPassword1" name="exampleInputPassword1" required>
                          <span onclick="togglePassword('exampleInputPassword1', 'togglePasswordIcon1')" class="eye-icon" style="cursor: pointer;">
                            <img src="https://i.postimg.cc/1X6pBnHZ/eyeOpen.png" id="togglePasswordIcon1" alt="Toggle Password" >
                          </span>
                          <span id="passwordError" class="text-danger error-message" style="color: red;"></span> 
                          <p class="mt-1 text-end" style="font-size: 12px;">Quên mật khẩu?
                              <a href="#">Đặt lại</a>
                          </p>
                      </div>
                      <button type="submit" class="btn mt-4">ĐĂNG NHẬP</button>
                      <p style="font-size: 14px;">Chưa có tài khoản? <a href="#" class="modal_link_createAccount">Đăng ký tài khoản</a></p>
                      <div id="loginMessage" class="text-center mt-3 text-success"></div>
                    </form>
              </div>
          </div>
        </div>
      </div>
  </div>
  </div>
<!-- phần nội dung -->
<div class="content">
  <div class="ct1 row g-0" style="height: 700px;">
    <div class="row g-0">
      <div class="col-md-8 d-none d-md-block">
      <img src="https://placehold.co/1600x900?text=Smartphone+Store+Banner" alt="Cửa hàng điện thoại" style="width: 100%; height: 550px; object-fit: cover;">
      </div>
      <div class="col-12 col-md-4" style="background-color:#efebe2; height: 550px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
        <h2 class="line-heading pb-3" style="font-size: 1.7rem; font-weight: bold; color: #555; letter-spacing: 2px; width: 320px;">
          SMARTPHONE CHÍNH HÃNG GIÁ TỐT
        </h2>
        <p style="width: 280px;">Cập nhật liên tục iPhone, Samsung, Xiaomi cùng ưu đãi trả góp 0%.</p>
              <?php
                $link = "Category.php";
                if ($isUserLoggedIn) {
                    $link .= "?id_user=" . $id_user;
                }
              ?>
          <a class="pt-3" href="<?php echo $link; ?>" style="text-decoration: none;">
          <button  type="button" style="background-color: #6f4f37; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
              <strong>XEM SẢN PHẨM</strong>
          </button>
        </a>
      </div>
    </div>
    
    
    <div class="col-12" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; font-size: 18px;">
      <p class="pt-4"> <em><strong>Hệ thống bán điện thoại và phụ kiện công nghệ chính hãng.</strong></em></p>
      <p><em>Bảo hành rõ ràng, hỗ trợ kỹ thuật nhanh, giao hàng toàn quốc.</em></p>
    </div>
    
</div>
  <div class="ct2">
    <div class="product-list" >
      <div class="row px-5 g-5 ">
        <div class="col-4 col-md-4 px-2">
          <div class="product-item horizontal-product-item" style="position: relative;">
              <div class="product-image">
                  <img src="https://placehold.co/900x900?text=iPhone" class="main-img" alt="iPhone">
                  <img src="https://placehold.co/900x900?text=iPhone+Series" class="hover-img" alt="iPhone Hover">
              </div>
              <a class="pt-3" href="Category.php?id_chinh=1" style="text-decoration: none;">
              <h2 class="product-name horizontal-product-item text-center" style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%);">
                  <button type="button" style="background-color: white; color: #6f4f37;  padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                      <strong>IPHONE</strong>
                  </button>
              </h2>
            </a>
          </div>
      </div>
      
      <div class="col-4 col-md-4 px-2">
          <div class="product-item horizontal-product-item" style="position: relative;">
              <div class="product-image">
                  <img src="https://placehold.co/900x900?text=Samsung" class="main-img" alt="Samsung">
                  <img src="https://placehold.co/900x900?text=Galaxy+Series" class="hover-img" alt="Samsung Hover">
              </div>
              <a class="pt-3" href="Category.php?id_chinh=2" style="text-decoration: none;">
              <h2 class="product-name horizontal-product-item text-center" style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%);">
                  <button type="button" style="background-color: white; color: #6f4f37; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                      <strong>SAMSUNG</strong>
                  </button>
              </h2>
            </a>
          </div>
      </div>
      <div class="col-4 col-md-4 px-2">
          <div class="product-item horizontal-product-item" style="position: relative;">
              <div class="product-image">
                  <img src="https://placehold.co/900x900?text=Xiaomi" class="main-img" alt="Xiaomi">
                  <img src="https://placehold.co/900x900?text=Redmi+Series" class="hover-img" alt="Xiaomi Hover">
              </div>
              <a class="pt-3" href="Category.php?id_chinh=3" style="text-decoration: none;">
              <h2 class="product-name horizontal-product-item text-center" style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%);">
                  <button type="button" style="background-color: white; color: #6f4f37; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                      <strong>XIAOMI</strong>
                  </button>
              </h2>
            </a>
          </div>
      </div>
       </div>
    </div>
  </div>

  <div class="container py-5">
    <div class="row mb-3">
      <div class="col-12 text-center">
        <h2 class="line-heading" style="font-size: 1.8rem; color: #504f4f;">PHÂN LOẠI SẢN PHẨM</h2>
        <p style="color: #666;">Chọn nhanh danh mục điện thoại và phụ kiện đang kinh doanh.</p>
      </div>
    </div>
    <div class="row justify-content-center g-2">
      <?php
        $linkKetNoi = $p->ketnoi();
        $dmRs = mysqli_query($linkKetNoi, "SELECT dm_iddanhmuc, dm_ten FROM danhmuc ORDER BY dm_iddanhmuc ASC");
        if ($dmRs && mysqli_num_rows($dmRs) > 0) {
          while ($dm = mysqli_fetch_assoc($dmRs)) {
            $dmLink = "Category.php?id_chinh=" . $dm['dm_iddanhmuc'];
            if ($isUserLoggedIn) {
              $dmLink .= "&id_user=" . $id_user;
            }
            $dmTenHienThi = $p->chuanHoaTiengVietHienThi($dm['dm_ten']);
            echo '<div class="col-auto"><a href="' . $dmLink . '" class="btn" style="border:1px solid #6f4f37; color:#6f4f37; border-radius:24px; padding:8px 18px;">' . $dmTenHienThi . '</a></div>';
          }
        }
      ?>
    </div>
  </div>

  <div class="container pb-4">
    <div class="row mb-3">
      <div class="col-12 text-center">
        <h2 class="line-heading" style="font-size: 1.8rem; color: #504f4f;">SẢN PHẨM NỔI BẬT</h2>
        <p style="color: #666;">Thông tin các mẫu smartphone đang được quan tâm nhiều.</p>
      </div>
    </div>
    <div class="row g-4">
      <?php
        $p->xuatdssanpham("SELECT * FROM sanpham ORDER BY sp_ngaythemsp DESC LIMIT 8");
      ?>
    </div>
  </div>

  <div class="container pb-5">
    <div class="row mb-3">
      <div class="col-12 text-center">
        <h2 class="line-heading" style="font-size: 1.8rem; color: #504f4f;">SẢN PHẨM BÁN CHẠY</h2>
        <p style="color: #666;">Xếp hạng theo lượt mua, kết hợp ưu tiên sản phẩm gắn nhãn bán_chạy.</p>
      </div>
    </div>
    <div class="row g-4">
      <?php
        $sqlBanChay = "SELECT sanpham.*, IFNULL(SUM(donhang_chitiet.dhct_soluong), 0) AS tong_da_ban
                      FROM sanpham
                      LEFT JOIN donhang_chitiet ON donhang_chitiet.id_sanpham = sanpham.sp_id
                      GROUP BY sanpham.sp_id
                      ORDER BY tong_da_ban DESC, (sanpham.sp_thuoctinh = 'ban_chay') DESC, sanpham.sp_ngaythemsp DESC
                      LIMIT 8";
        $p->xuatdssanpham($sqlBanChay);
      ?>
    </div>
  </div>

  <div class="ct3">
    <div style="position: relative; width: 100%; height: 600px;">
      <img src="https://placehold.co/1600x900?text=Mobile+Technology" alt="Công nghệ điện thoại" style="width: 100%; height: 100%; object-fit: cover;">
  
      <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
          <h2 class="line-heading pb-3" style="font-size: 1.7rem; font-weight: bold; letter-spacing: 2px;color: white;">
              CAM KẾT HÀNG CHÍNH HÃNG 100%
          </h2>
            <p style="color: white;">Mỗi sản phẩm đều có hóa đơn, bảo hành và nguồn gốc rõ ràng.</p>
          <a class="pt-3" href="index.php" style="text-decoration: none;">
              <button type="button" style="background-color: white; color: #6f4f37; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                    <strong>Xem cam kết</strong>
              </button>
          </a>
      </div>
  </div>
</div>
<div class="ct4 pt-3" style="position: relative; height: 1500px; display: flex; background: linear-gradient(to bottom, white 0%, rgba(255, 255, 255, 0.82) 40%, rgba(255, 255, 255, 0.56) 60%, rgba(255, 255, 255, 0.1) 100%), url('https://placehold.co/1600x1200?text=Smartphone+Showroom'); background-size: cover; background-position: center center; background-repeat: no-repeat; text-align: center; color: #6f4f37; padding-top: 5rem;"> 
  <div class="pt-5" style="text-align: center; max-width: 600px; margin: 0 auto;">
    <p style="margin-bottom: 1rem;">Chúng tôi tin rằng trải nghiệm công nghệ tốt bắt đầu từ một chiếc điện thoại phù hợp nhu cầu và ngân sách.</p>
    <p>Đội ngũ Smartphone Hub luôn tư vấn cấu hình, camera, pin và hiệu năng để bạn dễ dàng lựa chọn máy.</p>
  </div>
</div>

<div class="ct5 pt-5 pb-5" style="display: flex; align-items: center; justify-content: center;">
  <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
  <h5 class="text-uppercase text-center fw-bold" style="letter-spacing: 20px;">
    the smartphone hub
  </h5>
  <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
</div>
</div>
 <!-- footer -->
 <footer id="footer">
  <div class="footer-top border-top" >
    <div class="container-fluid">

      <div class="row d-flex flex-wrap">
        <div class="col-12 col-md-4 footer-contact text-center g-0 " style="width: 39.5%;">
          <div class="footernav_contact d-flex align-items-center justify-content-center">
            <ul class="footernav_contact_list">
              <li class="footernav_contact_title text-uppercase pt-4" > <strong>Liên hệ</strong> </li>
              <li class="footernav_contact_li" id="id1">
                <p>
                  Mon - Fri: 8 am - 8 pm ET
                  <br>
                  Saturdays: 11 am - 4 pm ET
                </p>
              </li>
              <li class="footernav_contact_li"><a href="" class="footernav_contact_us_phone">Gọi: <span class="footerlink_contact_us_phone">097.114.1140</span> </a></li>
              <li class="footernav_contact_li"><a href="" class="footernav_contact_us_email">Email: <span class="footerlink_contact_us_email">support@smartphone-hub.vn</span></a></li>
            </ul>
          </div>

          <div class="footernav_NewSeller ">
              <h2 class="label">Nhận thông tin khuyến mãi</h2>
              <p id="p">Đăng ký để nhận mã giảm giá, thông tin đặt trước và ưu đãi trả góp.</p>
              <div class="row mb-3">
                <div class="col">
                    <div class="input-group">
                        <input type="email" class="form-control email-input" placeholder="Enter email address" aria-label="Enter email address">
                        <div class="input-group-append">
                            <button class="btn submit-button" type="button">
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " id="footer_contact_help" style="width: 15%; ">
          <div class="footer-columns ms-4">
            <strong class="footer-columns_contact_title text-uppercase " style="margin-right: 80px;">help</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Câu hỏi thường gặp</a></li>
              <li  class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Giao hàng và đổi trả</a></li>
              <li  class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Hướng dẫn trả góp</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Bảo hành và sửa chữa</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Bảng giá sản phẩm</a></li>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " style="width: 17%;">
          <div class="footer-columns ms-2">
            <strong class="footer-columns_contact_title text-uppercase" style="margin-right: 35px;">Smartphone Hub</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Giới thiệu cửa hàng</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Đối tác phân phối</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Tin tức công nghệ</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Tuyển dụng</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Cộng đồng người dùng</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Thu cũ đổi mới</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Bán sỉ doanh nghiệp</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="Posts.php" class="footer-columns_link">Tin công nghệ</a></li>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " style="width: 13%;">
          <div class="footer-columns ms-2">
            <strong class="footer-columns_contact_title text-uppercase"  style="margin-right: 30px;">Thương hiệu nổi bật</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link text-start">Apple</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">Samsung</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">Xiaomi</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">OPPO</a></li>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " style="width: 14%;">
          <div class="footer-columns ms-2">
            <strong class="footer-columns_contact_title text-uppercase" style="margin-right: 40px;">Locations</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link ">District 1, Ho Chi Minh</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link ">Cau Giay District, Ha Noi</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid border-top">
      <div class="row" style="width: 100%; height: 50px; position: relative; ">
        <div class="col-md-8 col-12 footer_section footer_section">
          <div class="footernav_legal">
            <ul class="footernav_legal_ul ">
              <li class="footernav_legal_li"><a href="" class="footernav_legal_link">Terms</a></li>
              <li class="footernav_legal_li"><a href="" class="footernav_legal_link">Privacy</a></li>
              <li class="footernav_legal_li"><a href="" class="footernav_legal_link">Accessibility</a></li>
              <li class="footernav_legal_li"><a href="" class="footernav_legal_link">Do Not Sell My Info </a></li>
              <li class="footernav_legal_li"><p href="" class="footernav_legal_copyright">&#169; Smartphone Hub 2026, All Rights Reserved</p></li>
            </ul>
          </div>
        </div>
        <div class=" col-md-4 col-12 footernav_section_social text-center order-md-last order-first mt-3 mt-md-0">
          <ul class="fooernav_social_ul">
            <li class="footernav_social_li"><a href="" class="footernav_social_link"><img src="https://i.postimg.cc/C12YFdkX/instagram.png" class="bi" alt="" srcset=""></a></li>
            <li class="footernav_social_li"><a href="" class="footernav_social_link"><img src="https://i.postimg.cc/j52t0ywy/facebook.png" class="bi" id= "bi-facebook" alt="" srcset=""></i></a></li>
            <li class="footernav_social_li"><a href="" class="footernav_social_link"><i class="bi"> TikTok</i></a></li>
            <li class="footernav_social_li"><a href="" class="footernav_social_link"><img src="https://i.postimg.cc/mZc17HXc/pinterest.png" class="bi"  id= "bi-pinterest" alt="" srcset=""></a></li>
            <li class="footernav_social_li"><a href="" class="footernav_social_link"><i class="bi">Journal</i></a></li>
          </ul>
        </div>
      </div>
    </div>
</footer>
  
 <!-- tìm kiếm -->
  <script src="../JS/timkiem.js"></script>
</body>
</html>












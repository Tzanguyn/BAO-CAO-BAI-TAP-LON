<?php
session_start();
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null; 
$isUserLoggedIn = isset($_SESSION['user_email']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user' && isset($_SESSION['id_user']);
if (!isset($_SESSION['user_email']) || $_SESSION['user_role'] !== 'user') {
    echo '<meta http-equiv="refresh" content="0;url=Category.php">';
    exit(); 
}
?>
<?php
include("../CLASS/Xuatttsanpham.php");
$p = new dulieu(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Thông Tin Đơn Hàng</title>
    <link rel="stylesheet" href="../CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/header.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/modal_dk.css">
    <link rel="stylesheet" href="../CSS/modal_dn.css">
    <link rel="stylesheet" href="../CSS/sanphamm.css">
    <link rel="stylesheet" href="../CSS/thongtindonhang.css">
    <script src="../JS/jquery-3.7.1.min.js"></script>
    <script src="../JS/bootstrap.bundle.min.js"></script>
    <script src="../JS/nav.js"></script>
    <script src="../JS/table.js"></script>
    <script src="../JS/passwordToggle.js"></script>
    <script src="../JS/login.js"></script>
    <script src="../JS/createAccount.js"></script>
    <script src="../JS/modalSwitch.js"></script>
    <script src="../JS/donhangchitiet.js?v=20260325_05"></script>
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
<div id="hop_dung_noidung">
        <div class="row">
            <!-- Cột Thông Tin Giỏ Hàng -->
            <div class="col-md-5">
                <div id="thongtin_donhang">
                    <h3>Thông Tin Giỏ Hàng</h3>
                    <div id="danh_sach_giohang">
                        <!-- Sản phẩm trong giỏ hàng -->
                        <?php
                          // session_start();
                          if (isset($_SESSION['donhang_tam'])) {
                              $p->xuatthongtindonhang();
                          }
                          ?>
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['huy_donhang'])) {
                            $p->xoaDonHang(); // Gọi phiên bản mới không cần ID
                        }
                        ?>
           </div>
          </div>
        </div>
            <!-- Cột Nhập Thông Tin Giao Hàng -->
            <div class="col-md-7">
                <div id="khung_nhap_thongtin">
                    <h3>Thông Tin Giao Hàng</h3>
                    <form id="form_thanhtoan">
                      <div class="khoang_cach_duoi">
                          <label for="email">Email</label>
                          <input type="email" class="o_nhap" id="email" name="email" placeholder="Nhập email của bạn" required>
                      </div>

                      <div class="khoang_cach_duoi">
                          <label for="ho_va_ten">Họ và Tên</label>
                          <input type="text" class="o_nhap" id="ho_va_ten" name="ho_va_ten" placeholder="Nhập họ và tên" required>
                      </div>

                      <div class="khoang_cach_duoi">
                          <label for="dia_chi">Địa chỉ</label>
                          <input type="text" class="o_nhap" id="dia_chi" name="dia_chi" placeholder="Nhập địa chỉ" required>
                      </div>

                      <div class="row">
                          <div class="col-md-6 khoang_cach_duoi">
                              <label for="so_dien_thoai">Số điện thoại</label>
                              <input type="tel" class="o_nhap" id="so_dien_thoai" name="so_dien_thoai" placeholder="Nhập số điện thoại" required>
                          </div>
                          <div class="col-md-6 khoang_cach_duoi">
                              <label for="thanh_pho">Thành phố</label>
                              <input type="text" class="o_nhap" id="thanh_pho" name="thanh_pho" placeholder="Nhập thành phố" required>
                          </div>
                      </div>
                      <?php if (isset($_SESSION['dh_id_moi'])): ?>
                        <input type="hidden" id="id_dh" name="id_dh" value="<?= $_SESSION['dh_id_moi'] ?>">
                      <?php endif; ?>
                      <div id="xacnhan" class="mt-3" style="text-align: center;">
                          <button type="submit" class="nut_bam" id="xacnhan_donhang">
                              Xác nhận đơn hàng & Thanh toán
                          </button>
                      </div>
                  </form>

                </div>
        
        </div>
    </div>
</div>
</div>
 <!-- footer -->
 <footer id="footer" class="mt-5">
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
              <p id="p">Sign up for first dibs on new collections and much more.</p>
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
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">FAOs</a></li>
              <li  class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Shipping & Returns</a></li>
              <li  class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Gift Cards</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Care & Asembly</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Catalog</a></li>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " style="width: 17%;">
          <div class="footer-columns ms-2">
            <strong class="footer-columns_contact_title text-uppercase" style="margin-right: 35px;">Smartphone Hub</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Our Story</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Artisan Partners</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Press</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Careers</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Ambassador Program</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Thu cũ đổi mới</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="" class="footer-columns_link">Corporate Sales & Gifting</a></li>
              <li class="footer-columns_contact_li mt-2"><a href="Posts.php" class="footer-columns_link">Tin công nghệ</a></li>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-2 footer-contact " style="width: 13%;">
          <div class="footer-columns ms-2">
            <strong class="footer-columns_contact_title text-uppercase"  style="margin-right: 30px;">Our Brands</strong>
            <ul class="footer-columns_contact_list text-start mt-3">
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link text-start">Havenly</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">Intrior Define</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">The Inside</a></li>
              <li class="footer-columns_contact_li mt-2 "><a href="" class="footer-columns_link">St.Frank</a></li>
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











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu</title>
    <link rel="stylesheet" href="../CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/header.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/modal_dk.css">
    <link rel="stylesheet" href="../CSS/modal_dn.css">
    <link rel="stylesheet" href="../CSS/sanphamm.css">
    <link rel="stylesheet" href="../CSS/modal_chi_tiet_san_pham.css">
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
    <div class="banner row text-center text-white mb-0">
      <a id="shop-link" href="Category.php?id_chinh=1" style="text-decoration: none;">
          <p class="text-white mt-1">Đang mở bán:
              <span id="shop-name" class="text-white mt-1 fw-bold">CỬA HÀNG KHUYẾN MÃI</span>
              <i class="bi bi-arrow-right text-white"></i>
          </p>
      </a>
    </div>
    <div class="ct5 pt-5 pb-5" style="display: flex; align-items: center; justify-content: center;">
        <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
        <h5 class="text-uppercase text-center fw-bold" style="letter-spacing: 20px;">
          smartphone hub
        </h5>
        <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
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
                          <input type="text" class="form-control" id="exampleInputFirstName" aria-describedby="firstNameError">
                          <span id="firstNameError" class="error-message" style="color: red;"></span>
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputLastName" class="form-label">Họ</label>
                          <input type="text" class="form-control" id="exampleInputLastName" aria-describedby="lastNameError">
                          <span id="lastNameError" class="error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputEmail" class="form-label">Địa chỉ email</label>
                          <input type="email" class="form-control" id="exampleInputEmail" aria-describedby="emailError">
                          <span id="emailError" class="error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3 mt-4">
                          <label for="exampleInputPassword" class="form-label">Mật khẩu</label>
                          <input type="password" class="form-control" id="exampleInputPassword" aria-describedby="passwordError">
                          <span id="passwordError" class="error-message" style="color: red;"></span> 
                          <span onclick="togglePassword('exampleInputPassword', 'togglePasswordIcon')" class="eye-icon1" style="cursor: pointer;">
                              <img src="https://i.postimg.cc/1X6pBnHZ/eyeOpen.png" id="togglePasswordIcon" alt="Toggle Password">
                          </span>
                      </div>
                      <button type="submit" class="btn mt-4">TẠO TÀI KHOẢN</button>
                      <p class="p_modal" style="font-size: 15px;">Đã có tài khoản?<a href="#" class="modal_link_login">Đăng nhập</a></p>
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
                          <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                          <span id="emailError" class="text-danger error-message" style="color: red;"></span> 
                      </div>
                      <div class="mb-3">
                          <label for="exampleInputPassword1" class="form-label">Mật khẩu</label>
                          <input type="password" class="form-control" id="exampleInputPassword1">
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

<!-- Phần nội dung -->
<div class="content">
  <div class="ct1 row g-0" style="height: 700px;">
    <div class="row g-0">
        <div class="col-12" style="position: relative; height: 550px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
          <!-- Video background -->
          <!-- <video autoplay muted loop style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            <source src="../IMAGES/video giá»›i thiá»‡u website.mp4" type="video/mp4">
          </video> -->
            <img src="https://i.postimg.cc/GpgCZ9rY/Header-3.webp" alt="Không gian cửa hàng smartphone" style="width: 100%; height: 100%; object-fit: cover;">

      
          <!-- Content over video -->
          <div style="position: relative; z-index: 2;">
            <h1 class="line-heading pb-3" style="font-size: 1.7rem; font-weight: bold; color: #fff; letter-spacing: 2px; width: 900px;">
              SMARTPHONE HUB - CHUYÊN GIA ĐIỆN THOẠI CHÍNH HÃNG
            </h1>
            <p style="width: 280px; color: white;"></p>
            <a class="pt-3" href="index.php" style="text-decoration: none;">
              <button type="button" style="background-color: #6f4f37; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                <strong>TRANG CHỦ</strong>
              </button>
            </a>
          </div>
        </div>
      </div>
</div>
  <div class="ct3">
    <div style="position: relative; width: 100%; height: 600px;">
      <img src="https://i.postimg.cc/sxnWfYwy/THU-CONG.jpg" alt="Khách hàng trải nghiệm điện thoại" style="width: 100%; height: 100%; object-fit: cover;">
  
      <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
          <h1 class="line-heading pb-3" style="font-size: 1.7rem; font-weight: bold; letter-spacing: 2px;color: white;">  
            Hành trình Smartphone Hub: Từ cửa hàng nhỏ đến hệ thống bán điện thoại uy tín
          </h1>
          <p style="color: white;">Smartphone Hub bắt đầu từ nhu cầu đơn giản: giúp người dùng mua đúng điện thoại phù hợp trong hàng ngàn mẫu máy trên thị trường. Giai đoạn đầu, chúng tôi chỉ bán một số model phổ biến, nhưng luôn đặt tiêu chí chính hãng và bảo hành minh bạch lên hàng đầu. Theo thời gian, nhờ sự tin tưởng của khách hàng, hệ thống đã mở rộng danh mục iPhone, Samsung, Xiaomi cùng nhiều phụ kiện thiết yếu. Chúng tôi đầu tư vào đội ngũ tư vấn kỹ thuật để giúp khách hàng so sánh cấu hình, camera, pin và hiệu năng theo nhu cầu thực tế. Mục tiêu của Smartphone Hub là trở thành điểm đến đáng tin cậy cho mọi người khi cần mua máy mới, nâng cấp điện thoại hoặc sửa chữa nhanh. Chúng tôi tiếp tục cải tiến mỗi ngày để mang đến trải nghiệm mua sắm công nghệ an tâm và hiệu quả hơn.</p>
          <a class="pt-3" href="index.php" style="text-decoration: none;">
              <button type="button" style="background-color: white; color: #6f4f37; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
                    <strong><a href="../PHP/Category.php" style="background-color: white; color: #6f4f37;  text-decoration: none;">XEM ĐIỆN THOẠI</a></strong>
              </button>
          </a>
      </div>
  </div>
</div>
<div class="ct4 pt-3" style="position: relative; height: 1500px; display: flex; background: linear-gradient(to bottom, white 0%, rgba(255, 255, 255, 0.8) 40%, rgba(255, 255, 255, 0.5) 60%, rgba(255, 255, 255, 0) 100%), url('https://i.postimg.cc/BbNTL9Zr/note-1-5-MB-3688px-1600x-progressive.webp'); background-size: cover; background-position: center center; background-repeat: no-repeat; text-align: center; color: #6f4f37; padding-top: 5rem;"> 
  <div class="pt-5" style="text-align: center; max-width: 600px; margin: 0 auto;">
    <p style="margin-bottom: 1rem;">Chúng tôi tin rằng một sản phẩm chỉ thực sự đẹp khi được tạo ra trong một môi trường tử tế và chỉn chu. Vì vậy, chúng tôi luôn chọn lọc kỹ lưỡng để mang những giá trị tốt nhất đến với bạn.</p>
    <p>Mỗi bộ sưu tập đều được hoàn thiện từ vật liệu chất lượng cao, được thiết kế tỉ mỉ và chế tác bởi những người thợ lành nghề.</p>
  </div>
</div>

<div class="ct5 pt-5 pb-5" style="display: flex; align-items: center; justify-content: center;">
  <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
  <h5 class="text-uppercase text-center fw-bold" style="letter-spacing: 20px;">
    smartphone hub
  </h5>
  <hr class="mt-4 pt-2 mx-5" style="width: 20%; margin: 0;">
</div>
</div>

</body>
</html>













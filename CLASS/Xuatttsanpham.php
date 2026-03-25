<?php
include ("Ketnoi.php");
class dulieu extends tmdt
{
    public function chuanHoaTiengVietHienThi($text)
    {
        $normalizationMap = array(
            'DIEN THOAI' => 'ĐIỆN THOẠI',
            'Dien thoai' => 'Điện thoại',
            'dien thoai' => 'điện thoại',
            'PHU KIEN' => 'PHỤ KIỆN',
            'Phu kien' => 'Phụ kiện',
            'phu kien' => 'phụ kiện',
            'KHUYEN MAI' => 'KHUYẾN MÃI',
            'Khuyen mai' => 'Khuyến mãi',
            'khuyen mai' => 'khuyến mãi',
            'TIN CONG NGHE' => 'TIN CÔNG NGHỆ',
            'Tin cong nghe' => 'Tin công nghệ',
            'tin cong nghe' => 'tin công nghệ',
            'TRANG CHU' => 'TRANG CHỦ',
            'Trang chu' => 'Trang chủ',
            'trang chu' => 'trang chủ',
            'CHUYEN GIA' => 'CHUYÊN GIA',
            'Chuyen gia' => 'Chuyên gia',
            'chuyen gia' => 'chuyên gia',
            'CHINH HANG' => 'CHÍNH HÃNG',
            'Chinh hang' => 'Chính hãng',
            'chinh hang' => 'chính hãng',
            'Danh muc' => 'Danh mục',
            'danh muc' => 'danh mục',
            'SAN PHAM' => 'SẢN PHẨM',
            'San pham' => 'Sản phẩm',
            'san pham' => 'sản phẩm',
            'chup anh rat dep' => 'chụp ảnh rất đẹp',
            'Chup anh rat dep' => 'Chụp ảnh rất đẹp',
            'rat dep' => 'rất đẹp',
            'Rat dep' => 'Rất đẹp',
            'pin ben' => 'pin bền',
            'Pin ben' => 'Pin bền',
            'man hinh' => 'màn hình',
            'Man hinh' => 'Màn hình',
            'sac nhanh' => 'sạc nhanh',
            'Sac nhanh' => 'Sạc nhanh',
            'hieu nang' => 'hiệu năng',
            'Hieu nang' => 'Hiệu năng',
            'thoi luong pin' => 'thời lượng pin',
            'Thoi luong pin' => 'Thời lượng pin',
            'on dinh' => 'ổn định',
            'On dinh' => 'Ổn định',
            'mau dep' => 'màu đẹp',
            'Mau dep' => 'Màu đẹp',
            'ben bi' => 'bền bỉ',
            'Ben bi' => 'Bền bỉ',
            'can bang' => 'cân bằng',
            'Can bang' => 'Cân bằng',
            'chat luong' => 'chất lượng',
            'Chat luong' => 'Chất lượng',
            'xuat xu' => 'xuất xứ',
            'Xuat xu' => 'Xuất xứ',
            'nguoi dung' => 'người dùng',
            'Nguoi dung' => 'Người dùng',
            'thiet ke' => 'thiết kế',
            'Thiet ke' => 'Thiết kế',
            'moi tac vu' => 'mọi tác vụ',
            'Moi tac vu' => 'Mọi tác vụ',
            'gon nhe' => 'gọn nhẹ',
            'Gon nhe' => 'Gọn nhẹ',
            'gia thanh' => 'giá thành',
            'Gia thanh' => 'Giá thành',
            'phu hop' => 'phù hợp',
            'Phu hop' => 'Phù hợp',
            'tong hop' => 'tổng hợp',
            'Tong hop' => 'Tổng hợp',
            'gia tri' => 'giá trị',
            'Gia tri' => 'Giá trị',
            'gia tot' => 'giá tốt',
            'Gia tot' => 'Giá tốt',
            'hop ly' => 'hợp lý',
            'Hop ly' => 'Hợp lý',
            'cao cap' => 'cao cấp',
            'Cao cap' => 'Cao cấp',
            'pho thong' => 'phổ thông',
            'Pho thong' => 'Phổ thông',
            'lua chon' => 'lựa chọn',
            'Lua chon' => 'Lựa chọn',
            'tac vu' => 'tác vụ',
            'Tac vu' => 'Tác vụ',
            'cong nghe' => 'công nghệ',
            'Cong nghe' => 'Công nghệ',
            'day du' => 'đầy đủ',
            'Day du' => 'Đầy đủ',
            'qua nhiet' => 'quá nhiệt',
            'Qua nhiet' => 'Quá nhiệt',
            'manh me' => 'mạnh mẽ',
            'Manh me' => 'Mạnh mẽ',
            'dung lau' => 'dùng lâu',
            'Dung lau' => 'Dùng lâu',
            'chan dung' => 'chân dung',
            'Chan dung' => 'Chân dung',
            'chup dem' => 'chụp đêm',
            'Chup dem' => 'Chụp đêm',
            'thuong hieu' => 'thương hiệu',
            'Thuong hieu' => 'Thương hiệu',
            'tam gia' => 'tầm giá',
            'Tam gia' => 'Tầm giá',
            'nhu cau' => 'nhu cầu',
            'Nhu cau' => 'Nhu cầu',
            'toc do' => 'tốc độ',
            'Toc do' => 'Tốc độ',
            'Huong dan' => 'Hướng dẫn',
            'huong dan' => 'hướng dẫn',
            'Danh gia' => 'Đánh giá',
            'danh gia' => 'đánh giá',
            'co gi moi' => 'có gì mới',
            'Co gi moi' => 'Có gì mới',
            'thay doi' => 'thay đổi',
            'Thay doi' => 'Thay đổi',
            'quyet dinh' => 'quyết định',
            'Quyet dinh' => 'Quyết định',
            'nang cap' => 'nâng cấp',
            'Nang cap' => 'Nâng cấp',
            'chon may' => 'chọn máy',
            'Chon may' => 'Chọn máy',
            'chup anh' => 'chụp ảnh',
            'Chup anh' => 'Chụp ảnh',
            'cong viec' => 'công việc',
            'Cong viec' => 'Công việc',
            'de giup' => 'để giúp',
            'De giup' => 'Để giúp'
        );

        return str_ireplace(array_keys($normalizationMap), array_values($normalizationMap), $text);
    }

    public function xuatdsdanhmuc($sql)
    {
        $link = $this->ketnoi();
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);
    
        if ($i > 0) {
            $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
    
            while ($row = mysqli_fetch_array($ketqua)) {
                $dm_iddanhmuc = $row['dm_iddanhmuc'];
                $dm_ten = $this->chuanHoaTiengVietHienThi($row['dm_ten']);
                $dm_mota = $this->chuanHoaTiengVietHienThi($row['dm_mota']);
                $dm_anhsub1 = $row['dm_anhsub1'];
                $dm_anhsub2 = $row['dm_anhsub2'];
    
                $sql_danhmuccon = "SELECT dmc_tencon, dmc_idcon FROM danhmuccon WHERE dm_iddanhmuc = $dm_iddanhmuc";
                $ketqua_danhmuccon = mysqli_query($link, $sql_danhmuccon);
    
                $danhmuccon_list = '';
                while ($row_con = mysqli_fetch_array($ketqua_danhmuccon)) {
                    $dmc_idcon = $row_con['dmc_idcon'];
                    $dmc_tencon = $this->chuanHoaTiengVietHienThi($row_con['dmc_tencon']);
                    $url_dmc = "Category.php?id_con=$dmc_idcon";
                    if ($id_user) {
                        $url_dmc .= "&id_user=$id_user";
                    }
                    $danhmuccon_list .= '<a href="'.$url_dmc.'">' . $dmc_tencon . '</a>';
                }
    
                $url_dm = "Category.php?id_chinh=$dm_iddanhmuc";
                if ($id_user) {
                    $url_dm .= "&id_user=$id_user";
                }
    
                echo '
                    <li class="nav-item">
                        <a class="nav-link" href="'.$url_dm.'">'.$dm_ten.'</a>
                        <ul class="sub_menu" style="height: 350px;">
                            <div class="row">
                                <div class="dau" style="font-size: 14px;">
                                    <li>
                                        ' . $danhmuccon_list . '
                                        <a href="'.$url_dm.'">Xem tất cả</a>
                                    </li>
                                </div>
                                <div class="giua">
                                    <img src="'. $dm_anhsub1 .' " alt="'.$dm_ten.'" style="width: 200px; height:265px;">
                                </div>
                                <div class="duoi">
                                    <img src="' . $dm_anhsub2 .'" alt="'.$dm_ten.'" style="width: 400px; height:265px;">
                                </div>
                            </div>
                        </ul>
                    </li>
                ';
            }
        } else {
            echo "Không có dữ liệu";
        }
    }
    
    public function xuatmenumannho($sql)
    {
        $link = $this->ketnoi();
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);
    
        if ($i > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $dm_iddanhmuc = $row['dm_iddanhmuc'];
                $dm_ten = $this->chuanHoaTiengVietHienThi($row['dm_ten']);
                echo '
                    <li class="nav-item"><a class="nav-link" href="Category.php?id_chinh=' . $dm_iddanhmuc . '">' . $dm_ten . '</a></li>
                ';
            }
        } else {
            echo "Không có dữ liệu";
        }
    }
    
    public function linkheader(){
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
        $current_page = basename($_SERVER['PHP_SELF']);
        if (isset($_GET['id_con']) || isset($_GET['id_chinh'])) {
            $id_con = isset($_GET['id_con']) ? (int)$_GET['id_con'] : null;
            $id_chinh = isset($_GET['id_chinh']) ? (int)$_GET['id_chinh'] : null;
            $category_link = "Category.php";
            if ($id_user) {
                $category_link .= "?id_user=" . $id_user;
                if ($id_con) {
                    $category_link .= "&id_con=" . $id_con;
                } elseif ($id_chinh) {
                    $category_link .= "&id_chinh=" . $id_chinh;
                }
            } else {
                if ($id_con) {
                    $category_link .= "?id_con=" . $id_con;
                } elseif ($id_chinh) {
                    $category_link .= "?id_chinh=" . $id_chinh;
                }
            }
            echo '
            <div class="banner row text-center text-white mb-0">
                <a id="shop-link" href="' . $category_link . '" style="text-decoration: none;">
                    <p class="text-white mt-1">Đang mở bán:
                        <span id="shop-name" class="text-white mt-1 fw-bold">ĐIỆN THOẠI</span>
                        <i class="bi bi-arrow-right text-white"></i>
                    </p>
                </a>
            </div>';
            
        }
        elseif ($current_page === 'index.php') {
            $category_link = "Category.php";
        if ($id_user) {
            $category_link .= "?id_user=" . $id_user;
        }
        echo '
            <div class="banner row text-center text-white mb-0">
                <a id="shop-link" href="' . $category_link . '" style="text-decoration: none;">
                    <p class="text-white mt-1">Đang mở bán:
                        <span id="shop-name" class="text-white mt-1 fw-bold">ĐIỆN THOẠI</span>
                        <i class="bi bi-arrow-right text-white"></i>
                    </p>
                </a>
            </div>';
        }
        
        else {
            $home_link = "index.php";
            if ($id_user) {
                $home_link .= "?id_user=" . $id_user;
            }
            echo '
            <div class="banner row text-center text-white mb-0">
                <a id="shop-link" href="' . $home_link . '" style="text-decoration: none;">
                    <p class="text-white mt-1">Đang mở bán:
                        <span id="shop-name" class="text-white mt-1 fw-bold">TRANG CHỦ</span>
                        <i class="bi bi-arrow-right text-white"></i>
                    </p>
                </a>
            </div>';
        }
        
    }
    public function xuatdssanpham($sql)
    {
        $link = $this->ketnoi(); 
        $ketqua = mysqli_query($link, $sql);
        if ($ketqua === false) {
            $ketqua = mysqli_query($link, "SELECT * FROM sanpham ORDER BY sp_id DESC");
        }

        $i = $ketqua ? mysqli_num_rows($ketqua) : 0;

        if ($i === 0) {
            $ketquaDuPhong = mysqli_query($link, "SELECT * FROM sanpham ORDER BY sp_id DESC");
            if ($ketquaDuPhong && mysqli_num_rows($ketquaDuPhong) > 0) {
                $ketqua = $ketquaDuPhong;
                $i = mysqli_num_rows($ketqua);
            }
        }
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
    
        if ($i > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $sp_id = $row['sp_id'];
                $sp_ten = $this->chuanHoaTiengVietHienThi($row['sp_ten']);
                $sp_gia = $row['sp_gia'];
                $sp_anh1 = $row['sp_anh1'];
                $sp_anh2 = $row['sp_anh2'];
                $ct_danhgia = '0.0';
                $ct_mota = '';
                $ct_luotdanhgia = 0;
                $kichthuoc_array = array();
    
                $chitiet = "SELECT ct_luotdanhgia, ct_kichthuoc, ct_danhgia, ct_motangan
                            FROM sanpham_chitiet 
                            WHERE sp_id = $sp_id";
                $ketqua_chitiet = mysqli_query($link, $chitiet);
                
                while ($row_chitiet = mysqli_fetch_array($ketqua_chitiet)) {
                    $ct_danhgia = $row_chitiet['ct_danhgia'];
                    $ct_mota = $this->chuanHoaTiengVietHienThi($row_chitiet['ct_motangan']);
                    $ct_luotdanhgia = $row_chitiet['ct_luotdanhgia'];
                    $ct_kichthuoc = $row_chitiet['ct_kichthuoc'];
                    $kichthuoc_array = explode(',', $ct_kichthuoc);
                }
                // Tạo link cho chi tiết sản phẩm nếu có user
                $chitietsanpham_link = "chitietsanpham.php?sp_id=" . $sp_id;
                if ($id_user) {
                    $chitietsanpham_link .= "&id_user=" . $id_user;
                }
    
                echo '
                    <div class="col-3 col-md-3 px-2">
                    <a href="' . $chitietsanpham_link . '">
                        <div class="product-item horizontal-product-item" data-category="' . $sp_id . '" data-name="" data-price="' . $sp_gia . '" data-image="' . $sp_anh1 . '">
                            <div class="product-image">
                                <img src="' . $sp_anh1 . '" class="main-img" alt="' . $sp_ten . '">
                                <img src="' . $sp_anh2 . '" class="hover-img" alt="' . $sp_ten . '">
                            </div>
                            <h2 class="product-name horizontal-product-item text-start text-uppercase">' . $sp_ten . '</h2>
                            <p class="chi_tiet_sp text-start">' . $ct_mota . '</p>
                            <div class="row justify-content-between align-items-center">
                                <div class="rating">
                                    ' . $ct_danhgia . '
                                    <span class="review-count">(' . $ct_luotdanhgia . ' đánh giá)</span>
                                </div>
                                <div class="d-flex justify-content-start align-items-center">
                                    <p class="product-price mt-3" style="width: auto;">' . number_format($sp_gia, 0, ',', '.') . ' VND</p>
                                    <button class="view-details-btn" style="width: auto;">
                                        
                                            <img src="https://i.postimg.cc/bNcMh14k/themgiohang.png" alt="" style= "width:30px; height: 30px;">
                 
                                    </button>
                    </a>
                                    <label for="color-select-' . $sp_id . '" style="display:none;">Chọn phiên bản:</label>
                                    <select id="color-select-' . $sp_id . '" style="display:none;">';
    
                foreach ($kichthuoc_array as $kichthuoc) {
                    echo '<option value="' . $kichthuoc . '">' . $kichthuoc . '</option>';
                }
    
                echo '
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>';
            }
        } else {
            echo '<div class="row pt-3 pb-5">
                    <hr style="width: 200%; margin: 0 auto;">
                    <div class="h2 text-center line-heading" style="font-size: 24px; font-weight: bold; margin-bottom: 20px; margin-top: 20px; clear:both ">
                        DANH MỤC TRỐNG !!!
                    </div>
                    <hr style="width: 200%; margin: 0 auto;">
                  </div>';
        }
    }
    
    public function slidedanhmuc($sql)
    {
        $link = $this->ketnoi(); 
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);
    
        if ($i > 0) {
            if (isset($_GET['id_con'])) {
                $danhmuccon_id = (int)$_GET['id_con'];
                $sql_danhmuccon = "SELECT dmc_idcon, dmc_mota, dmc_motachitiet FROM danhmuccon WHERE dmc_idcon = '$danhmuccon_id'";
                $ketqua_danhmuccon = mysqli_query($link, $sql_danhmuccon);
    
                if (mysqli_num_rows($ketqua_danhmuccon) > 0) {
                    while ($row_dmc = mysqli_fetch_array($ketqua_danhmuccon)) {
                        $dmc_mota = $this->chuanHoaTiengVietHienThi($row_dmc['dmc_mota']);
                        $dmc_motachitiet = $this->chuanHoaTiengVietHienThi($row_dmc['dmc_motachitiet']);

                        echo '
                        <div class="row pt-3 pb-5">
                            <div class="h2 text-center line-heading" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">
                                ' . $dmc_mota . '
                            </div>
                            <div class="text-center" style="max-width: 700px; margin: 0 auto; font-size: 15px; line-height: 1.5; color: #555;">
                                ' . $dmc_motachitiet . '
                            </div>
                        </div>';
                    }
                }
            } 
            // Nếu không có id_con nhưng có id_chinh
            else if (isset($_GET['id_chinh'])) {
                $danhmuc_id = (int)$_GET['id_chinh'];
                $sql_danhmuc = "SELECT dm_mota, dm_motachitiet, dm_anh1, dm_anh2, dm_anh3 FROM danhmuc WHERE dm_iddanhmuc = '$danhmuc_id'";
                $ketqua_danhmuc = mysqli_query($link, $sql_danhmuc);
    
                if (mysqli_num_rows($ketqua_danhmuc) > 0) {
                    while ($row_dm = mysqli_fetch_array($ketqua_danhmuc)) {
                        $dm_mota = $this->chuanHoaTiengVietHienThi($row_dm['dm_mota']);
                        $dm_motachitiet = $this->chuanHoaTiengVietHienThi($row_dm['dm_motachitiet']);
                        $dm_anh1 = $row_dm['dm_anh1'];
                        $dm_anh2 = $row_dm['dm_anh2'];
                        $dm_anh3 = $row_dm['dm_anh3'];
 
                        echo '
                        <div id="carouselExampleIndicators" class="carousel slide">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="' . $dm_anh1 . '" class="d-block w-100" alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="' . $dm_anh2 . '" class="d-block w-100" alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="' . $dm_anh3 . '" class="d-block w-100" alt="...">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                        <div class="row pt-3 pb-5">
                            <div class="h2 text-center line-heading" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">
                                ' . $dm_mota . '
                            </div>
                            <div class="text-center" style="max-width: 700px; margin: 0 auto; font-size: 15px; line-height: 1.5; color: #555;">
                                ' . $dm_motachitiet . '
                            </div>
                        </div>';
                    }
                }
            }
        } else {
            echo "Không có dữ liệu";
        }
    }
    
    public function anhdaidien($sql)
    {
                echo '
                    <a href="#"><img src="https://i.postimg.cc/0QCwcHtN/logout.png" alt="Login" id="nutdangnhap" style="width: 20px; height: 20px;"></a>
                ';
    }
    
    public function xuatthongtinchitiet($sql)
    {
        $link = $this->ketnoi();
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);
        
        if ($i > 0) {
            $row = mysqli_fetch_array($ketqua);
            $sp_id = $row['sp_id'];
            $sp_ten = $this->chuanHoaTiengVietHienThi($row['sp_ten']);
            $sp_gia = $row['sp_gia'];
            $sp_anh1 = $row['sp_anh1'];
            
            $chitiet = "SELECT * FROM sanpham_chitiet WHERE sp_id = $sp_id";
            $ketqua_chitiet = mysqli_query($link, $chitiet);
            $rows = mysqli_fetch_array($ketqua_chitiet);
            
            $ct_mota = $this->chuanHoaTiengVietHienThi($rows['ct_motangan']);
            $ct_kichthuoc = $rows['ct_kichthuoc'];
            $ct_album1 = $rows['ct_album1'];
            $ct_album2 = $rows['ct_album2'];
            $ct_album3 = $rows['ct_album3'];
            $ct_motachitiet = $this->chuanHoaTiengVietHienThi($rows['ct_motachitiet']);
            $ct_xuatxu = $this->chuanHoaTiengVietHienThi($rows['ct_xuatxu']);
            $kichthuoc_array = explode(',', $ct_kichthuoc);
            $gia_hienthi = number_format($sp_gia, 0, ',', '.') . ' VND';
            
            echo '
                <div class="container mb-5 product-details">
                    <div class="row g-0">
                        <!-- Cột Trái: Hình ảnh sản phẩm -->
                        <div class="col-md-6">
                            <div class="border-0">
                                <img id="mainImage" src="' . $sp_anh1 . '" class="product-image" style="width:550px; height: 450px;" alt="Sản phẩm">
                                <div class="d-flex justify-content-center ">
                                    <div class="row">
                                        <div class="col-12 mb-2 mt-0">
                                            <img src="' . $ct_album1 . '" class="thumbnail " style="width:180px; height:180px;" onclick="changeImage(this)">
                                            <img src="' . $ct_album2 . '" class="thumbnail" style="width:180px; height:180px;" onclick="changeImage(this)">
                                            <img src="' . $ct_album3 . '" class="thumbnail" style="width:180px; height:180px;" onclick="changeImage(this)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cột Phải: Thông tin sản phẩm -->
                        <div class="col-md-6" style="background-color: #f9f9f9;padding:10px;">
                            <h1 id="ten">' . $sp_ten . '</h1>
                            <p id="gia_sp" data-raw-price="' . $sp_gia . '">' . $gia_hienthi . '</p>
                            <p id="xuatxu_sp"><label id="label-style"><i>Xuất xứ: ' . $ct_xuatxu . '</i></label></p>
                            <p>Mô tả ngắn: ' . $ct_mota . '</p>
                            <p>
                                <strong>
                                    <label for="size-select-' . $sp_id . '">Phiên bản bộ nhớ:</label>
                                    <br>
                                </strong>
                                <select id="size-select-' . $sp_id . '" style="width:120px" class="form-control w-25">';
            
            foreach ($kichthuoc_array as $kichthuoc) {
                echo '<option value="' . $kichthuoc . '">' . $kichthuoc . '</option>';
            }
            
            echo '
                                </select>
                            </p>
                            <div>
                            </div>
                            <p class="mt-3"><strong>Số lượng:</strong></p>
                            <input type="number" name="so_luong" id="so_luong-' . $sp_id . '" value="1" min="1" class="form-control w-25" onchange="tinhTongTien(' . $sp_gia . ', this.value, ' . $sp_id . ')">
                            <p class="mt-3"><strong>Tổng tiền: </strong><span id="tong_tien-' . $sp_id . '" data-raw-total="' . $sp_gia . '">' . $gia_hienthi . '</span></p>
                            <div class="mt-3">
                                <div class="col-12 mt-4">
                                    <button type="button" class="add-to-cart-btnn" onclick="submit1(' . $sp_id . ')">Thêm vào giỏ hàng</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="background-color:#f9f9f9;">
                        <div class="product-description mt-5">
                            <h1>Mô tả</h1>
                            <div class="tab-content active" id="description">
                                <p id="product-story">' . $ct_motachitiet . '</p>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function tinhTongTien(gia, so_luong, sp_id) {
                        var tong_tien = gia * so_luong;
                        var tongTienEl = document.getElementById("tong_tien-" + sp_id);
                        tongTienEl.setAttribute("data-raw-total", tong_tien);
                        tongTienEl.innerText = new Intl.NumberFormat("vi-VN").format(tong_tien) + " VND";
                    }
                </script>
            ';
        } else {
            echo 'Dữ liệu không được load thành công';
        }
    }
    
    public function xuatgiohang($sql)
    {     
        $link = $this->ketnoi();
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);     
    
        if ($i > 0) {
            $row = mysqli_fetch_array($ketqua);
            $gh_id = $row['gh_id'];
            $gh_tongtien = $row['gh_tongtien'];
    
            $chitiet = "SELECT * FROM giohang_chitiet WHERE gh_id = $gh_id";
            $ketqua_chitiet = mysqli_query($link, $chitiet);
    
            while ($rows = mysqli_fetch_array($ketqua_chitiet)) {
                $ctgh_id = $rows['ctgh_id'];
                $ghct_anhsp = $rows['ghct_anhsp'];
                $ghct_tensp = $rows['ghct_tensp'];
                $ctgh_kichthuoc = $rows['ctgh_kichthuoc'];
                $ctgh_soluong = $rows['ctgh_soluong'];
                $ctgh_gia = $rows['ctgh_gia'];
                $tongtien_sp = $rows['ctgh_tongtien'];
                $gia_hienthi = number_format($ctgh_gia, 0, ',', '.') . ' VND';
                $tong_hienthi = number_format($ctgh_soluong * $ctgh_gia, 0, ',', '.') . ' VND';
      
                echo '
                    <div class="cart-item" id="cart-item-' . $ctgh_id . '">
                        <input type="checkbox" name="selected_items[]" value="' . $ctgh_id . '">
                        <img src="' . $ghct_anhsp . '" alt="' . $ghct_tensp . '">
                        <h2>' . $ghct_tensp . '</h2>
                        <p>Phien ban: <span>' . $ctgh_kichthuoc . '</span></p>
                        <div class="price-quantity" style="width: 350px; text-align: center">
                            <span class="item-price" data-raw-price="' . $ctgh_gia . '">' . $gia_hienthi . '</span> x 
                            <input type="number" name="quantity[' . $ctgh_id . ']" class="quantity" value="' . $ctgh_soluong . '" min="1" data-id="' . $ctgh_id . '">
                             = <span class="total-price" data-id="' . $ctgh_id . '" data-raw-total="' . ($ctgh_soluong * $ctgh_gia) . '">' . $tong_hienthi . '</span>
                        </div>
                        <span class="remove-item" data-id="' . $ctgh_id . '" style="width: 50px; text-align: center">&times;</span>
                    </div>
                ';
            }
        }
    }
    
    public function dssp_donhang($selected_items) {
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
        $selected_items_str = implode(",", array_map('intval', $selected_items));
        $link = $this->ketnoi(); 
    
//Lấy các sản phẩm được chọn
        $query_chitiet = "SELECT * FROM giohang_chitiet WHERE gh_id IN 
                          (SELECT gh_id FROM giohang WHERE gh_iduser = '$id_user') 
                          AND ctgh_id IN ($selected_items_str)";
        $result_chitiet = mysqli_query($link, $query_chitiet);
        $tong_tien = 0;
        $danhsach_sp = array();
    
        while ($row = mysqli_fetch_array($result_chitiet)) {
            $item = array(
                'id_sanpham' => $row['ctgh_idsp'],
                'so_luong'   => $row['ctgh_soluong'],
                'gia_ban'    => $row['ctgh_gia'],
                'thanh_tien' => $row['ctgh_tongtien'],
                'tensp'      => $row['ghct_tensp'],
                'anhsp'      => $row['ghct_anhsp']
            );
            $tong_tien += $row['ctgh_tongtien'];
            $danhsach_sp[] = $item;
        }
//Lưu vào session
        $_SESSION['donhang_tam'] = array(
            'user_id' => $id_user,
            'tong_tien' => $tong_tien,
            'trang_thai' => 'Cho_xac_nhan',
            'san_pham' => $danhsach_sp
        );
        mysqli_close($link);
    
        echo "<script>window.location.href='Donhang.php';</script>";
    }

    public function xuatthongtindonhang() {
        if (!isset($_SESSION['donhang_tam'])) {
            echo "<p>Không có đơn hàng tạm trong phiên làm việc.</p>";
            return;
        }
    
        $donhang = $_SESSION['donhang_tam'];
        $tong_tien = $donhang['tong_tien'];
        $danhsach_sp = $donhang['san_pham'];
        $tong_tien_hienthi = number_format((float)$tong_tien, 0, ',', '.');
    
        foreach ($danhsach_sp as $sp) {
            $anh = $sp['anhsp'];
            $ten = $sp['tensp'];
            $soluong = $sp['so_luong'];
            $gia = $sp['gia_ban'];
            $sp_tongtien = $sp['thanh_tien'];
            $gia_hienthi = number_format((float)$gia, 0, ',', '.');
            $sp_tongtien_hienthi = number_format((float)$sp_tongtien, 0, ',', '.');
    
            echo '
                <div class="muc_giohang">
                    <img src="' . $anh . '">
                    <div>
                        <p><strong>Sản phẩm:</strong> ' . $ten . '</p>
                        <p><strong>Số lượng:</strong> ' . $soluong . '</p>
                        <p><strong>Giá:</strong> ' . $gia_hienthi . ' VND</p>
                        <p><strong>Tổng:</strong> ' . $sp_tongtien_hienthi . ' VND</p>
                    </div>
                </div>
            ';
        }
    
        echo '
            </div>
            <div id="tong_tien" style="text-align: center;">
                Tổng tiền: <span>' . $tong_tien_hienthi . ' VND</span>
            </div>
            <div style="text-align: center; margin-top: 10px;">
                <form method="POST">
                    <button type="submit" name="huy_donhang" class="nut_bam nut_huy">❌ Hủy Đơn Hàng</button>
                </form>
        ';
    }
    public function xuatthongtindonhangchitiet($dh_id)
    {
        $link = $this->ketnoi();
        $query_dh = "SELECT * FROM donhang WHERE dh_id = '$dh_id'";
        $ketqua = mysqli_query($link, $query_dh);
    
        if (!$ketqua) {
            die("Lỗi truy vấn đơn hàng: " . mysqli_error($link));
        }
    
        $row = mysqli_fetch_array($ketqua);
        $dh_tongtien = $row['dh_tongtien'];
        $dh_tongtien_hienthi = number_format((float)$dh_tongtien, 0, ',', '.');
        $query_ctdh = "SELECT * FROM donhang_chitiet WHERE dh_id = '$dh_id'";
        $kq_ctdh = mysqli_query($link, $query_ctdh);
    
        if (!$kq_ctdh) {
            die("Lỗi truy vấn chi tiết đơn hàng: " . mysqli_error($link));
        }
    
        while ($rows = mysqli_fetch_array($kq_ctdh)) {
            $anh = $rows['dhct_anhsp'];
            $ten = $rows['dhct_tensp'];
            $soluong = $rows['dhct_soluong'];
            $gia = $rows['dhct_giabansp'];
            $sp_tongtien = $rows['dhct_thanhtien'];
            $gia_hienthi = number_format((float)$gia, 0, ',', '.');
            $sp_tongtien_hienthi = number_format((float)$sp_tongtien, 0, ',', '.');
    
            echo '
                <div class="muc_giohang">
                    <img src="'. $anh . '">
                    <div>
                        <p><strong>Sản phẩm:</strong>' . $ten . '</p>
                        <p><strong>Số lượng:</strong> ' . $soluong . '</p>
                        <p><strong>Giá:</strong> '.$gia_hienthi.' VND</p>
                        <p><strong>Tổng:</strong> '.$sp_tongtien_hienthi.' VND</p>
                    </div>
                </div>
            ';
        }
    
        echo '   
            </div>
            </div>
            <div id="tong_tien" style="text-align: center;">
                Tổng tiền: <span>'.$dh_tongtien_hienthi.' VND</span>
            </div>
            <div style="text-align: center; margin-top: 10px;">
                <form method="POST">
                    <button type="submit" name="huy_donhang" class="nut_bam nut_huy">❌ Hủy Đơn Hàng</button>
                </form>
            </div>
        </div>';
    }  
    public function xoaDonHang() {
            unset($_SESSION['donhang_tam']);
            unset($_SESSION['dh_id_moi']);
            echo "<script>window.location.href = 'Bag.php';</script>";
    }
    public function hienThiThongTinDonHang($id_user, $id_donhang) {
        $conn =  $this->ketnoi();

        $query_vc = "SELECT * FROM vanchuyen WHERE user_id = '$id_user' AND dh_id = '$id_donhang' LIMIT 1";
        $result_vc = mysqli_query($conn, $query_vc);
        $vanchuyen = mysqli_fetch_assoc($result_vc);
    
        $query_dh = "SELECT * FROM donhang WHERE dh_id = '$id_donhang'";
        $result_dh = mysqli_query($conn, $query_dh);
        $donhang = mysqli_fetch_assoc($result_dh);
    
        $query_sp = "SELECT * FROM donhang_chitiet WHERE dh_id = '$id_donhang'";
        $result_sp = mysqli_query($conn, $query_sp);
        echo '
        <div class="col-md-8">
            <div class="invoice-info">
                <div class="row">
                    <div class="col-md-6 info-group">
                        <label>Tên người nhận:</label>
                        <p>' . $vanchuyen['vc_tenKH'] . '</p>
                    </div>
                    <div class="col-md-6 info-group">
                        <label>Số điện thoại:</label>
                        <p>' . $vanchuyen['vc_sdt'] . '</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 info-group">
                        <label>Địa chỉ giao hàng:</label>
                        <p>' . $vanchuyen['vc_diachi'] . '</p>
                    </div>
                    <div class="col-md-6 info-group">
                        <label>Ngày đặt hàng:</label>
                        <p>' .$donhang['dh_ngaytao']. '</p>
                    </div>
                </div>
            </div>
    
            <!-- Danh sách sản phẩm -->
            <table class="table product-table table-bordered">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody>';
    
                while ($sp = mysqli_fetch_assoc($result_sp)) {
                    echo '<tr>
                            <td class="product-name">' . $sp['dhct_tensp'] . '</td>
                            <td>' . number_format($sp['dhct_giabansp'], 0, ',', '.') . '₫</td>
                            <td>' . $sp['dhct_soluong'] . '</td>
                            <td>' . number_format($sp['dhct_thanhtien'], 0, ',', '.') . '₫</td>
                        </tr>';
                }

        $tong_tien_hienthi = number_format((float)$donhang['dh_tongtien'], 0, ',', '.');

        echo '  </tbody>
            </table>
        </div>';
        
        echo '
        <div class="col-md-4">
            <div class="total-price" style="text-align: center;">
                Tổng Tiền: '.$tong_tien_hienthi.'đ 
            <br>💰 💰 💰 💰 💰
            </div>';
    
        mysqli_close($conn);
    }
    public function xuatlichsudonhang() {
        if (!isset($_SESSION['id_user'])) {
            echo "<p>Bạn chưa đăng nhập!</p>";
            return;
        }
        $id_user = $_SESSION['id_user'];
        $conn = $this->ketnoi();

        mysqli_set_charset($conn, 'utf8');
    
        $query = "SELECT dh_id, dh_tongtien, dh_trangthai, dh_ngaytao
                  FROM donhang 
                  WHERE user_id = '$id_user' 
                  ORDER BY dh_ngaytao DESC";
        $result = mysqli_query($conn, $query);
    
        echo '<div class="container">';
        echo '<h2>Lịch sử đơn hàng</h2>';
        echo '<table>
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>';
    
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['dh_id'];
            $ngay = date("d/m/Y", strtotime($row['dh_ngaytao']));
            $tong = number_format($row['dh_tongtien'], 0, ',', '.') . '₫';
            $trangthai = $row['dh_trangthai'];
            if ($trangthai == 'Cho_xac_nhan') {
                $btn = "
                    <form method='POST' action='../PHP/Donhangchitiet.php?dh_id=$id'>
                        <input type='hidden' name='dh_id' value='$id'>
                        <input type='submit' name='thanhtoan' class='btn-cancel' value='Thanh toán' />
                        <button class='btn-cancel' onclick=\"huyDonHang($id)\">Hủy</button>
                    </form>";
            } else if ($trangthai == 'Da_thanh_toan') {
                $btn = "<button class='btn-cancel' disabled>Không thể hủy</button>";
            } else if ($trangthai == 'Thanhtoan_Thatbai') {
                $btn = "
                    <form method='POST' action='../PHP/Donhangchitiet.php?dh_id=$id'>
                        <input type='hidden' name='dh_id' value='$id'>
                      <input type='submit' name='thanhtoan' class='btn-cancel' value='Thanh toán' />
                    <button class='btn-cancel' onclick=\"huyDonHang($id)\">Hủy</button>
                    </form>";
            }else if ($trangthai == 'Dang_giao') {
                $btn = "<button class='btn-cancel' disabled>Đang giao - Không thể hủy</button>";
            } else if ($trangthai == 'Da_giao') {
                $btn = "<button class='btn-cancel' disabled>Đã giao - Không thể hủy</button>";
            } else if ($trangthai == 'Da_huy') {
                $btn = "<button class='btn-cancel' disabled>Đơn đã hủy</button>";
            } else {
                $btn = "<button class='btn-cancel' disabled>Không rõ trạng thái</button>";
            }
    
            echo "<tr>
                    <td>#{$id}</td>
                    <td>{$ngay}</td>
                    <td>{$tong}</td>
                    <td>{$trangthai}</td>
                    <td>{$btn}</td>
                  </tr>";
        }
    
        echo '</tbody></table></div>';
        mysqli_close($conn);
    }
    public function luuthongtinthanhtoan()
    {
        $conn = $this->ketnoi();
        mysqli_set_charset($conn, 'utf8');
        $id_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;

        if (
            isset($_GET['partnerCode']) &&
            isset($_GET['orderId']) &&
            isset($_GET['amount']) &&
            isset($_GET['orderInfo']) &&
            isset($_GET['orderType']) &&
            isset($_GET['transId']) &&
            isset($_GET['payType']) &&
            isset($_GET['resultCode']) &&
            isset($_GET['extraData']) && is_numeric($_GET['extraData'])
        ) {
            if ($id_user <= 0) {
                echo "<p style='color:red'>Bạn chưa đăng nhập để xác nhận thanh toán.</p>";
                mysqli_close($conn);
                return;
            }

            $partnerCode = mysqli_real_escape_string($conn, $_GET['partnerCode']);
            $orderId = (int)$_GET['orderId'];
            $amount = mysqli_real_escape_string($conn, $_GET['amount']);
            $orderInfo = mysqli_real_escape_string($conn, urldecode($_GET['orderInfo']));
            $orderType = mysqli_real_escape_string($conn, $_GET['orderType']);
            $transId = (int)$_GET['transId'];
            $payType = mysqli_real_escape_string($conn, $_GET['payType']);
            $resultCode = mysqli_real_escape_string($conn, $_GET['resultCode']);
            $dh_id = (int)$_GET['extraData']; 
            $code_order = $dh_id;

            $check_dh_sql = "SELECT dh_id FROM donhang WHERE dh_id = '$dh_id' AND user_id = '$id_user' LIMIT 1";
            $check_dh_result = mysqli_query($conn, $check_dh_sql);
            if (!$check_dh_result || mysqli_num_rows($check_dh_result) === 0) {
                echo "<p style='color:red'>Không tìm thấy đơn hàng hợp lệ để cập nhật thanh toán.</p>";
                mysqli_close($conn);
                return;
            }

            $check_payment_sql = "SELECT orderId FROM thanhtoan_momo WHERE orderId = '$orderId' LIMIT 1";
            $check_payment_result = mysqli_query($conn, $check_payment_sql);
            $is_logged = $check_payment_result && mysqli_num_rows($check_payment_result) > 0;

            if (!$is_logged) {
                $sql = "INSERT INTO thanhtoan_momo 
                        (partnerCode, orderId, amount, orderInfo, orderType, transId, payType, code_cart) 
                        VALUES ('$partnerCode', '$orderId', '$amount', '$orderInfo', '$orderType', '$transId', '$payType', '$code_order')";

                if (!mysqli_query($conn, $sql)) {
                    echo "<p style='color:red'>Lỗi ghi log thanh toán!</p>";
                    mysqli_close($conn);
                    return;
                }
            }

            if ($resultCode === '0') {
                $update_sql = "UPDATE donhang SET dh_trangthai = 'Da_thanh_toan' WHERE dh_id = '$dh_id' AND user_id = '$id_user'";
                mysqli_query($conn, $update_sql);
                echo "<p style='color:green'>💰 Giao dịch thành công!</p>";
            } else {
                $update_sql = "UPDATE donhang SET dh_trangthai = 'Thanhtoan_Thatbai' WHERE dh_id = '$dh_id' AND user_id = '$id_user'";
                mysqli_query($conn, $update_sql);
                echo "<p style='color:red'>❌ Giao dịch thất bại hoặc đang xử lý...</p>";
            }
        }

        mysqli_close($conn);
    }

}
?>    
<?php
session_start();
ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

function json_response($payload, $conn = null)
{
    if ($conn) {
        mysqli_close($conn);
    }
    if (ob_get_length()) {
        ob_clean();
    }
    echo json_encode($payload);
    exit;
}

function ensure_vanchuyen_table($conn, &$errorMsg)
{
    $errorMsg = '';
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'vanchuyen'");
    if (!$check) {
        $errorMsg = mysqli_error($conn);
        return false;
    }

    if (mysqli_num_rows($check) > 0) {
        return true;
    }

    $createSql = "CREATE TABLE vanchuyen (
        vc_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        dh_id INT NOT NULL,
        vc_tenKH VARCHAR(255) NOT NULL,
        vc_email VARCHAR(255) NOT NULL,
        vc_sdt VARCHAR(30) NOT NULL,
        vc_diachi VARCHAR(255) NOT NULL,
        vc_thanhpho VARCHAR(100) NOT NULL,
        vc_ngaytao DATETIME NULL,
        INDEX idx_user_id (user_id),
        INDEX idx_dh_id (dh_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

    if (!mysqli_query($conn, $createSql)) {
        $errorMsg = mysqli_error($conn);
        return false;
    }

    return true;
}

function handle_shutdown_json_error()
{
    $err = error_get_last();
    if ($err && in_array($err['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR), true)) {
        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode(array("status" => "error", "code" => "fatal_error"));
    }
}

register_shutdown_function('handle_shutdown_json_error');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect('localhost', 'root', '', 'baitaplon');
    if (!$conn) {
        json_response(array("status" => "error", "code" => "db_connect_failed"));
    }

    $schemaError = '';
    if (!ensure_vanchuyen_table($conn, $schemaError)) {
        json_response(array("status" => "error", "code" => "schema_vanchuyen_failed", "message" => $schemaError), $conn);
    }

    $id_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : null;
    if ($id_user === null) {
        json_response(array("status" => "error", "code" => "not_logged_in"), $conn);
    }

    if (isset($_SESSION['donhang_tam'])) {
        $donhang_tam = $_SESSION['donhang_tam'];
        $tong_tien = $donhang_tam['tong_tien'];
        $selected_items = $donhang_tam['san_pham'];

        // Generate an explicit order id so old MySQL/PHP setups do not depend on mysqli_insert_id.
        $id_donhang = (int)time();
        $safe_guard = 0;
        while ($safe_guard < 1000) {
            $check_id_sql = "SELECT 1 FROM donhang WHERE dh_id = '$id_donhang' LIMIT 1";
            $check_id_rs = mysqli_query($conn, $check_id_sql);
            if (!$check_id_rs || mysqli_num_rows($check_id_rs) === 0) {
                break;
            }
            $id_donhang++;
            $safe_guard++;
        }

        $query_insert_dh = "INSERT INTO donhang (dh_id, user_id, dh_tongtien, dh_trangthai) 
                            VALUES ('$id_donhang', '$id_user', $tong_tien, 'Cho_xac_nhan')";
        if (mysqli_query($conn, $query_insert_dh)) {
            if ((int)$id_donhang <= 0) {
                $query_last_order = "SELECT MAX(dh_id) AS dh_id FROM donhang WHERE user_id = '$id_user'";
                $result_last_order = mysqli_query($conn, $query_last_order);
                if ($result_last_order && mysqli_num_rows($result_last_order) > 0) {
                    $row_last_order = mysqli_fetch_assoc($result_last_order);
                    $id_donhang = (int)$row_last_order['dh_id'];
                }
            }

            if ((int)$id_donhang <= 0) {
                $result_max_global = mysqli_query($conn, "SELECT MAX(dh_id) AS dh_id FROM donhang");
                if ($result_max_global && mysqli_num_rows($result_max_global) > 0) {
                    $row_max_global = mysqli_fetch_assoc($result_max_global);
                    $id_donhang = (int)$row_max_global['dh_id'];
                }
            }

            if ((int)$id_donhang <= 0) {
                json_response(array("status" => "error", "code" => "order_id_invalid", "message" => "Khong lay duoc ma don hang sau khi tao"), $conn);
            }
            $_SESSION['dh_id_moi'] = $id_donhang;

            foreach ($selected_items as $item) {
                $id_sanpham = $item['id_sanpham'];
                $so_luong = $item['so_luong'];
                $gia_ban = $item['gia_ban'];
                $thanh_tien = $item['thanh_tien'];
                $tensp = mysqli_real_escape_string($conn, $item['tensp']);
                $anhsp = mysqli_real_escape_string($conn, $item['anhsp']);

                $query_insert_ctdh = "INSERT INTO donhang_chitiet 
                    (dh_id, id_sanpham, dhct_soluong, dhct_giabansp, dhct_thanhtien, dhct_tensp, dhct_anhsp) 
                    VALUES ('$id_donhang', '$id_sanpham', $so_luong, $gia_ban, $thanh_tien, '$tensp', '$anhsp')";
                if (!mysqli_query($conn, $query_insert_ctdh)) {
                    json_response(array("status" => "error", "code" => "order_detail_insert_failed"), $conn);
                }
            }
        } else {
            json_response(array("status" => "error", "code" => "error_donhang"), $conn);
        }
    } else {
        json_response(array("status" => "error", "code" => "empty_cart"), $conn);
    }

    // Lưu thông tin vận chuyển
    $ten = mysqli_real_escape_string($conn, $_POST['ho_va_ten']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $dia_chi = mysqli_real_escape_string($conn, $_POST['dia_chi']);
    $sdt = mysqli_real_escape_string($conn, $_POST['so_dien_thoai']);
    $thanh_pho = mysqli_real_escape_string($conn, $_POST['thanh_pho']);

    $query_vanchuyen = "INSERT INTO vanchuyen 
        (user_id, dh_id, vc_tenKH, vc_email, vc_sdt, vc_diachi, vc_thanhpho, vc_ngaytao) 
        VALUES ('$id_user', '$id_donhang', '$ten', '$email', '$sdt', '$dia_chi', '$thanh_pho', NOW())
        ON DUPLICATE KEY UPDATE
        dh_id = VALUES(dh_id),
        vc_tenKH = VALUES(vc_tenKH),
        vc_email = VALUES(vc_email),
        vc_sdt = VALUES(vc_sdt),
        vc_diachi = VALUES(vc_diachi),
        vc_thanhpho = VALUES(vc_thanhpho),
        vc_ngaytao = VALUES(vc_ngaytao)";

    if (!mysqli_query($conn, $query_vanchuyen)) {
        json_response(array("status" => "error", "code" => "error_vanchuyen", "message" => mysqli_error($conn)), $conn);
    }

    foreach ($selected_items as $item) {
        $id_sanpham = $item['id_sanpham'];
        $query_delete_chitiet = "DELETE FROM giohang_chitiet 
                                 WHERE gh_id IN (SELECT gh_id FROM giohang WHERE gh_iduser = '$id_user') 
                                 AND ctgh_idsp = '$id_sanpham'";
        mysqli_query($conn, $query_delete_chitiet);
    }

    unset($_SESSION['donhang_tam']);

    json_response(array("status" => "success", "dh_id" => $id_donhang), $conn);

}
else {
    json_response(array("status" => "error", "code" => "invalid_method"));
}
?>

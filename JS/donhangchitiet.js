$(document).ready(function () {
    function validateForm() {
        let email = $("#email").val().trim();
        let name = $("#ho_va_ten").val().trim();
        let address = $("#dia_chi").val().trim();
        let phone = $("#so_dien_thoai").val().trim();
        let city = $("#thanh_pho").val().trim();
        let isValid = true;
        $(".error-text").remove();

        let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|net|edu|org|gov|vn|uk)$/;
        let nameRegex = /^[A-Za-zÀ-ỹ\s']+$/;
        let phoneRegex = /^(0|\+84)\d{9}$/;

        if (!emailRegex.test(email)) {
            $("#email").after("<div class='error-text' style='color:red;'>Email không hợp lệ.</div>");
            isValid = false;
        } else if (!nameRegex.test(name)) {
            $("#ho_va_ten").after("<div class='error-text' style='color:red;'>Tên không được có ký tự đặc biệt.</div>");
            isValid = false;
        } else if (address.length < 5) {
            $("#dia_chi").after("<div class='error-text' style='color:red;'>Địa chỉ không được quá ngắn.</div>");
            isValid = false;
        } else if (!phoneRegex.test(phone)) {
            $("#so_dien_thoai").after("<div class='error-text' style='color:red;'>SĐT phải có 10 chữ số và bắt đầu bằng 0 hoặc (+84).</div>");
            isValid = false;
        } else if (city.length < 2) {
            $("#thanh_pho").after("<div class='error-text' style='color:red;'>Hãy nhập thành phố hợp lệ.</div>");
            isValid = false;
        }

        return isValid;
    }

    // Gửi form bằng fetch
    $("#form_thanhtoan").on("submit", function (e) {
        e.preventDefault();

        if (!validateForm()) {
            alert("Vui lòng điền đầy đủ thông tin hợp lệ.");
            return;
        }

        let formData = new FormData(this);
        fetch('../CLASS/chitietdonhang.php', {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            let parsed;
            try {
                parsed = JSON.parse(data);
            } catch (e) {
                const raw = (data || "").toString().trim();
                alert("Đặt hàng thất bại! Phản hồi máy chủ: " + (raw ? raw.substring(0, 180) : "(rỗng)"));
                return;
            }

            if (parsed.status === "success") {
                window.location.href = "Donhangchitiet.php?dh_id=" + parsed.dh_id;
            } else {
                if (parsed.code === "not_logged_in") {
                    alert("Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.");
                    window.location.href = "Category.php";
                    return;
                }
                if (parsed.code === "empty_cart") {
                    alert("Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi đặt hàng.");
                    return;
                }
                if (parsed.code === "schema_vanchuyen_failed") {
                    alert("Lỗi cấu trúc dữ liệu bảng vận chuyển: " + (parsed.message || "unknown"));
                    return;
                }
                var detail = parsed.message ? (" - " + parsed.message) : "";
                alert("Đặt hàng thất bại! Mã lỗi: " + (parsed.code || "unknown") + detail);
            }
        })
        .catch(function () {
            alert("Không thể kết nối máy chủ. Vui lòng thử lại.");
        });

    });
});

function huyDonHang(dh_id) {
    if (confirm("Bạn có chắc muốn hủy đơn hàng này?")) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "../CLASS/xoadonhang.php", true); 
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || "Không thể hủy đơn hàng.");
                    }
                } catch (e) {
                    alert("Không thể xử lý phản hồi từ hệ thống.");
                }
            }
        };
        xhr.send("action=xoa_don_hang&dh_id=" + dh_id);
    }
}







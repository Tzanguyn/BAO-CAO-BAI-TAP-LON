function submit1(sp_id) {
    var anh = document.getElementById('mainImage').src;
    var baseUrl = window.location.origin;
    var relativePath = anh.replace(baseUrl + "/BAO%20CAO%20BAI%20TAP%20LON%20NHOM%2028/");
    var ten = document.getElementById('ten').textContent;
    var kichThuoc = document.getElementById("size-select-" + sp_id).value;
    var soLuong = document.getElementById("so_luong-" + sp_id).value;
    var giaEl = document.getElementById("gia_sp");
    var tongEl = document.getElementById("tong_tien-" + sp_id);
    var giaSanPham = giaEl.getAttribute("data-raw-price") || giaEl.textContent.replace(/[^\d.]/g, '');
    var tongtien = tongEl.getAttribute("data-raw-total") || tongEl.textContent.replace(/[^\d.]/g, '');

    var formData = new FormData();
    formData.append('sp_id', sp_id);
    formData.append('mainImage', relativePath);
    formData.append('ten', ten);
    formData.append('kich_thuoc', kichThuoc);
    formData.append('so_luong', soLuong);
    formData.append('gia_san_pham', giaSanPham);
    formData.append('tong_tien', tongtien);

    fetch('../CLASS/Themspvaogio.php', {
        method: 'POST',
        credentials: 'same-origin',
        body: formData
    })
    .then(response => {
        // Nếu server redirect về Category.php nghĩa là session chưa hợp lệ.
        if (response.redirected && response.url.indexOf('Category.php') !== -1) {
            alert('Bạn phải đăng nhập để thêm sản phẩm vào giỏ hàng!');
            window.location.href = '../PHP/Category.php';
            return null;
        }
        return response.text();
    })
    .then(data => {
        if (data === null) {
            return;
        }
        window.location.href = '../PHP/Bag.php';
    })
    .catch(err => {
        console.error("Lỗi fetch:", err);
        alert('Có lỗi khi thêm sản phẩm vào giỏ hàng. Vui lòng thử lại!');
    });
}

CREATE TABLE IF NOT EXISTS baiviet (
    bv_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    bv_tieude VARCHAR(255) NOT NULL,
    bv_mota_ngan TEXT NOT NULL,
    bv_noidung TEXT NOT NULL,
    bv_anh VARCHAR(255) NOT NULL,
    bv_tacgia VARCHAR(100) NOT NULL DEFAULT 'Admin',
    bv_trangthai ENUM('hien', 'an') NOT NULL DEFAULT 'hien',
    bv_ngaytao DATETIME NOT NULL,
    bv_ngaycapnhat DATETIME NOT NULL,
    PRIMARY KEY (bv_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

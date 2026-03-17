START TRANSACTION;

UPDATE danhmuc
SET
  dm_anh1 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/1400x900/?iphone'
    WHEN 2 THEN 'https://source.unsplash.com/1400x900/?samsung,phone'
    WHEN 3 THEN 'https://source.unsplash.com/1400x900/?xiaomi,smartphone'
    WHEN 4 THEN 'https://source.unsplash.com/1400x900/?oppo,smartphone'
    WHEN 5 THEN 'https://source.unsplash.com/1400x900/?vivo,phone'
    ELSE 'https://source.unsplash.com/1400x900/?phone,accessories'
  END,
  dm_anh2 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/1400x900/?iphone,camera'
    WHEN 2 THEN 'https://source.unsplash.com/1400x900/?samsung,galaxy'
    WHEN 3 THEN 'https://source.unsplash.com/1400x900/?xiaomi,device'
    WHEN 4 THEN 'https://source.unsplash.com/1400x900/?android,phone'
    WHEN 5 THEN 'https://source.unsplash.com/1400x900/?smartphone,portrait'
    ELSE 'https://source.unsplash.com/1400x900/?charger,earbuds'
  END,
  dm_anh3 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/1400x900/?iphone,pro'
    WHEN 2 THEN 'https://source.unsplash.com/1400x900/?samsung,s24'
    WHEN 3 THEN 'https://source.unsplash.com/1400x900/?xiaomi,14'
    WHEN 4 THEN 'https://source.unsplash.com/1400x900/?oppo,reno'
    WHEN 5 THEN 'https://source.unsplash.com/1400x900/?vivo,v-series'
    ELSE 'https://source.unsplash.com/1400x900/?tech,accessory'
  END,
  dm_anhsub1 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/900x1200/?iphone,closeup'
    WHEN 2 THEN 'https://source.unsplash.com/900x1200/?samsung,display'
    WHEN 3 THEN 'https://source.unsplash.com/900x1200/?xiaomi,phone,closeup'
    WHEN 4 THEN 'https://source.unsplash.com/900x1200/?oppo,phone,display'
    WHEN 5 THEN 'https://source.unsplash.com/900x1200/?vivo,smartphone'
    ELSE 'https://source.unsplash.com/900x1200/?earbuds,charger'
  END,
  dm_anhsub2 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/1400x900/?iphone,store'
    WHEN 2 THEN 'https://source.unsplash.com/1400x900/?samsung,store'
    WHEN 3 THEN 'https://source.unsplash.com/1400x900/?xiaomi,store'
    WHEN 4 THEN 'https://source.unsplash.com/1400x900/?android,store'
    WHEN 5 THEN 'https://source.unsplash.com/1400x900/?phone,showroom'
    ELSE 'https://source.unsplash.com/1400x900/?mobile,accessories,shop'
  END;

UPDATE sanpham
SET
  sp_anh1 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/900x1200/?iphone,smartphone'
    WHEN 2 THEN 'https://source.unsplash.com/900x1200/?samsung,smartphone'
    WHEN 3 THEN 'https://source.unsplash.com/900x1200/?xiaomi,smartphone'
    WHEN 4 THEN 'https://source.unsplash.com/900x1200/?oppo,smartphone'
    WHEN 5 THEN 'https://source.unsplash.com/900x1200/?vivo,smartphone'
    ELSE 'https://source.unsplash.com/900x1200/?mobile,accessory'
  END,
  sp_anh2 = CASE dm_iddanhmuc
    WHEN 1 THEN 'https://source.unsplash.com/900x1200/?iphone,phone,detail'
    WHEN 2 THEN 'https://source.unsplash.com/900x1200/?samsung,phone,detail'
    WHEN 3 THEN 'https://source.unsplash.com/900x1200/?xiaomi,phone,detail'
    WHEN 4 THEN 'https://source.unsplash.com/900x1200/?android,phone,detail'
    WHEN 5 THEN 'https://source.unsplash.com/900x1200/?mobile,device,detail'
    ELSE 'https://source.unsplash.com/900x1200/?charger,earbuds,phone'
  END;

UPDATE sanpham_chitiet
SET
  ct_album1 = 'https://source.unsplash.com/1200x900/?smartphone,front',
  ct_album2 = 'https://source.unsplash.com/1200x900/?smartphone,back',
  ct_album3 = 'https://source.unsplash.com/1200x900/?smartphone,camera';

COMMIT;

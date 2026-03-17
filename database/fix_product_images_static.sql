START TRANSACTION;

UPDATE danhmuc
SET
  dm_anh1 = CONCAT('https://placehold.co/1400x900?text=', REPLACE(dm_ten, ' ', '+'), '+Banner+1'),
  dm_anh2 = CONCAT('https://placehold.co/1400x900?text=', REPLACE(dm_ten, ' ', '+'), '+Banner+2'),
  dm_anh3 = CONCAT('https://placehold.co/1400x900?text=', REPLACE(dm_ten, ' ', '+'), '+Banner+3'),
  dm_anhsub1 = CONCAT('https://placehold.co/900x1200?text=', REPLACE(dm_ten, ' ', '+'), '+Sub+1'),
  dm_anhsub2 = CONCAT('https://placehold.co/1400x900?text=', REPLACE(dm_ten, ' ', '+'), '+Sub+2');

UPDATE sanpham
SET
  sp_anh1 = CONCAT('https://placehold.co/900x1200?text=Product+', sp_id, '+Image+1'),
  sp_anh2 = CONCAT('https://placehold.co/900x1200?text=Product+', sp_id, '+Image+2');

UPDATE sanpham_chitiet
SET
  ct_album1 = CONCAT('https://placehold.co/1200x900?text=Detail+', sp_id, '+Album+1'),
  ct_album2 = CONCAT('https://placehold.co/1200x900?text=Detail+', sp_id, '+Album+2'),
  ct_album3 = CONCAT('https://placehold.co/1200x900?text=Detail+', sp_id, '+Album+3');

COMMIT;

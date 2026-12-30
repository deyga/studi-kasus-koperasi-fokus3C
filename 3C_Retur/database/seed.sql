USE koperasi;

INSERT INTO roles (id,name) VALUES (1,'admin'),(2,'kepala_toko'),(3,'kasir'),(4,'petugas_gudang');

INSERT INTO locations (id,name,type) VALUES
  (1,'Toko 1','toko'),(2,'Toko 2','toko'),(3,'Toko 3','toko'),(4,'Gudang Pusat','gudang');

-- Semua akun  memakai password: password123 
-- pasword di hash
INSERT INTO users (role_id,location_id,name,username,password_hash) VALUES
  (1,NULL,'Admin','admin','$2y$10$2kQVMXJT1068bD0hsmkI.un1H.jYiJkY917J0TJLjhgxqmUWLMUxu'),
  (2,1,'Kepala Toko 1','kepala1','$2y$10$TiYtygyxsD78uZ680C2Liel7L3Wu6jIdSau8NCRpigV2vKbBh97CC'),
  (2,2,'Kepala Toko 2','kepala2','$2y$10$39rve10abPLtKAMPsUUtc.Vspz3e.7xfgU27o.5VoAV1XodKkPXAa'),
  (2,3,'Kepala Toko 3','kepala3','$2y$10$0RSEi/nMBDbyDqjgr40HQuZG/3Losyk2x5f9HVHKIn6JO1/J1T00.'),
  (3,1,'Kasir 1A','kasir1a','$2y$10$xy/liCjqWuyhhp/ciAOJyOKURuz47C4Y0sa6TxBA9rmJfnYBqliE6'),
  (3,1,'Kasir 1B','kasir1b','$2y$10$Co19Tpq0m.zmPyuzwJjfiOEyaz8qjHD9bL4Be9hPzW4AhlQnWRJs6'),
  (3,2,'Kasir 2','kasir2','$2y$10$fZIBDL4iRLCfQ7vvYzhiD.nZ/ZlfsDXNV4KHBBGXNFFU6qWiWkTyy'),
  (3,3,'Kasir 3','kasir3','$2y$10$XglAJ8FPH5UjJ5OljEVq4.6ivxn7hhJYvW9jCzuOx/BzOhYcfUC4G'),
  (4,4,'Petugas Gudang','gudang','$2y$10$xEWEEDxEVjRVhoVkk0RQQeUu8NK1fIsVb7X4L1uXcJbRAResSa6La');

INSERT INTO products (id,sku,name,price) VALUES
  (1,'BRS-5KG','Beras 5 kg',75000),(2,'MYK-1L','Minyak Goreng 1 L',18000),(3,'GLA-1KG','Gula 1 kg',17000);

-- Gula di Toko 1 sengaja tinggal 1 untuk demo dua kasir
INSERT INTO stocks (location_id,product_id,qty) VALUES
  (1,1,20),(1,2,25),(1,3,1),(2,1,15),(2,2,15),(2,3,15),(3,1,10),(3,2,10),(3,3,10),(4,1,100),(4,2,100),(4,3,100);

INSERT INTO stock_movements (location_id,product_id,qty_change,type,user_id)
  SELECT location_id,product_id,qty,'awal',1 FROM stocks;

-- Penjualan  untuk demo retur: 5 Minyak Goreng di Toko 1 oleh kasir1a
INSERT INTO sales (id,invoice_no,location_id,cashier_id,total) VALUES (1,'INV-DEMO-001',1,5,90000);
INSERT INTO sale_items (sale_id,product_id,qty,unit_price) VALUES (1,2,5,18000);
UPDATE stocks SET qty = qty - 5 WHERE location_id = 1 AND product_id = 2;
INSERT INTO stock_movements (location_id,product_id,qty_change,type,reference_id,user_id) VALUES (1,2,-5,'penjualan',1,5);
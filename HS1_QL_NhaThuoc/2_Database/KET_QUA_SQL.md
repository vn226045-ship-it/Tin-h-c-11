# Kết quả chạy các câu SQL (`03_yeu_cau_SQL.sql`)

Chạy trên CSDL `QL_NhaThuoc` vừa tạo từ `01_tao_bang.sql` + `02_du_lieu_mau.sql` (MariaDB 10.11, tương thích MySQL). Kết quả dưới đây là kết quả thật, theo đúng thứ tự file. Với lệnh INSERT/UPDATE/DELETE, kết quả cho biết số dòng bị ảnh hưởng.


## 1) Them / sua / xoa  (Thanh vien 1)

```sql
INSERT INTO Thuoc VALUES ('T04','Ibuprofen 400mg','Ibuprofen','Vien',2500,'N01','Cong ty D');
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```

```sql
UPDATE Thuoc SET GiaBan = 2800 WHERE MaThuoc = 'T04';
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```

```sql
DELETE FROM Thuoc WHERE MaThuoc = 'T04';
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```


## 2) Tim kiem theo ten / theo ngay  (Thanh vien 2)

```sql
SELECT * FROM Thuoc WHERE TenThuoc LIKE '%para%';
```
Kết quả:
```
+---------+-------------------+-------------+-----------+--------+--------+------------+
| MaThuoc | TenThuoc          | HoatChat    | DonViTinh | GiaBan | MaNhom | NhaSanXuat |
+---------+-------------------+-------------+-----------+--------+--------+------------+
| T01     | Paracetamol 500mg | Paracetamol | Vien      |   1500 | N01    | Cong ty A  |
+---------+-------------------+-------------+-----------+--------+--------+------------+
```

```sql
SELECT * FROM HoaDon WHERE NgayBan BETWEEN '2026-11-01' AND '2026-11-30';
```
Kết quả:
```
+------+------------+------+------+----------+
| MaHD | NgayBan    | MaKH | MaNV | TongTien |
+------+------------+------+------+----------+
| HD01 | 2026-11-20 | K01  | NV02 |     7500 |
| HD02 | 2026-11-21 | K02  | NV02 |     6000 |
+------+------------+------+------+----------+
```


## 3) Sap xep theo ten / theo ngay  (Thanh vien 2)

```sql
SELECT * FROM LoThuoc WHERE HanDung <= DATE_ADD(CURDATE(), INTERVAL 90 DAY);  -- sap het han

SELECT * FROM Thuoc ORDER BY TenThuoc ASC;
```
Kết quả:
```
+------+---------+--------+-------------+------------+------------+
| MaLo | MaThuoc | SoLo   | NgaySanXuat | HanDung    | SoLuongTon |
+------+---------+--------+-------------+------------+------------+
| L01  | T01     | LO2501 | 2025-01-10  | 2027-01-10 |        500 |
| L02  | T02     | LO2502 | 2025-03-01  | 2026-12-15 |        200 |
| L03  | T03     | LO2503 | 2025-05-20  | 2026-06-30 |        300 |
+------+---------+--------+-------------+------------+------------+
+---------+-------------------+---------------+-----------+--------+--------+------------+
| MaThuoc | TenThuoc          | HoatChat      | DonViTinh | GiaBan | MaNhom | NhaSanXuat |
+---------+-------------------+---------------+-----------+--------+--------+------------+
| T02     | Amoxicillin 500mg | Amoxicillin   | Vien      |   3000 | N02    | Cong ty B  |
| T01     | Paracetamol 500mg | Paracetamol   | Vien      |   1500 | N01    | Cong ty A  |
| T03     | Vitamin C 1000mg  | Acid ascorbic | Vien      |   2000 | N03    | Cong ty C  |
+---------+-------------------+---------------+-----------+--------+--------+------------+
```

```sql
SELECT * FROM HoaDon ORDER BY NgayBan DESC;
```
Kết quả:
```
+------+------------+------+------+----------+
| MaHD | NgayBan    | MaKH | MaNV | TongTien |
+------+------------+------+------+----------+
| HD02 | 2026-11-21 | K02  | NV02 |     6000 |
| HD01 | 2026-11-20 | K01  | NV02 |     7500 |
+------+------------+------+------+----------+
```


## 4) Bao cao: tinh toan va thong ke  (Thanh vien 1)

```sql
SELECT h.MaHD, SUM(c.SoLuong * c.DonGia) AS TongTienTinhDuoc
FROM HoaDon h INNER JOIN CT_HoaDon c ON c.MaHD = h.MaHD GROUP BY h.MaHD;
```
Kết quả:
```
+------+------------------+
| MaHD | TongTienTinhDuoc |
+------+------------------+
| HD01 |             7500 |
| HD02 |             6000 |
+------+------------------+
```

```sql
SELECT NgayBan, SUM(TongTien) AS DoanhThu FROM HoaDon GROUP BY NgayBan;
```
Kết quả:
```
+------------+----------+
| NgayBan    | DoanhThu |
+------------+----------+
| 2026-11-20 |     7500 |
| 2026-11-21 |     6000 |
+------------+----------+
```

```sql
SELECT t.TenThuoc, SUM(l.SoLuongTon) AS TonKho
FROM Thuoc t INNER JOIN LoThuoc l ON l.MaThuoc = t.MaThuoc GROUP BY t.TenThuoc;
```
Kết quả:
```
+-------------------+--------+
| TenThuoc          | TonKho |
+-------------------+--------+
| Amoxicillin 500mg |    200 |
| Paracetamol 500mg |    500 |
| Vitamin C 1000mg  |    300 |
+-------------------+--------+
```


## 5) Cac cau DML theo slide: SELECT ... FROM ... WHERE ... ORDER BY ... INNER JOIN

_Liet ke thuoc va ten nhom thuoc, chi lay thuoc gia > 1000, sap xep theo gia giam dan_

```sql
SELECT t.TenThuoc, n.TenNhom, t.GiaBan
FROM Thuoc t INNER JOIN NhomThuoc n ON n.MaNhom = t.MaNhom
WHERE t.GiaBan > 1000
ORDER BY t.GiaBan DESC;
```
Kết quả:
```
+-------------------+-------------------+--------+
| TenThuoc          | TenNhom           | GiaBan |
+-------------------+-------------------+--------+
| Amoxicillin 500mg | Khang sinh        |   3000 |
| Vitamin C 1000mg  | Vitamin           |   2000 |
| Paracetamol 500mg | Giam dau - ha sot |   1500 |
+-------------------+-------------------+--------+
```

_Chi tiet hoa don: ngay ban, ten thuoc, so luong_

```sql
SELECT h.MaHD, h.NgayBan, t.TenThuoc, c.SoLuong
FROM HoaDon h INNER JOIN CT_HoaDon c ON c.MaHD = h.MaHD
              INNER JOIN LoThuoc l ON l.MaLo = c.MaLo
              INNER JOIN Thuoc t ON t.MaThuoc = l.MaThuoc
WHERE h.NgayBan >= '2026-11-01'
ORDER BY h.NgayBan, t.TenThuoc;
```
Kết quả:
```
+------+------------+-------------------+---------+
| MaHD | NgayBan    | TenThuoc          | SoLuong |
+------+------------+-------------------+---------+
| HD01 | 2026-11-20 | Paracetamol 500mg |       5 |
| HD02 | 2026-11-21 | Amoxicillin 500mg |       2 |
+------+------------+-------------------+---------+
```


## 6) Vi du mau theo slide (bang nhacsi/bannhac -> NhomThuoc/Thuoc)

_a) Chon cot MaThuoc, TenThuoc cua cac thuoc co MaNhom = 'N01', sap xep theo ten_

```sql
SELECT MaThuoc, TenThuoc
FROM Thuoc
WHERE MaNhom = 'N01'
ORDER BY TenThuoc;
```
Kết quả:
```
+---------+-------------------+
| MaThuoc | TenThuoc          |
+---------+-------------------+
| T01     | Paracetamol 500mg |
+---------+-------------------+
```

_b) Lien ket Thuoc voi NhomThuoc theo khoa MaNhom, lay TenThuoc va TenNhom_

```sql
SELECT Thuoc.TenThuoc, NhomThuoc.TenNhom
FROM Thuoc INNER JOIN NhomThuoc
ON Thuoc.MaNhom = NhomThuoc.MaNhom;
```
Kết quả:
```
+-------------------+-------------------+
| TenThuoc          | TenNhom           |
+-------------------+-------------------+
| Paracetamol 500mg | Giam dau - ha sot |
| Amoxicillin 500mg | Khang sinh        |
| Vitamin C 1000mg  | Vitamin           |
+-------------------+-------------------+
```

_c) Them hai dong moi vao bang NhomThuoc_

```sql
INSERT INTO NhomThuoc VALUES
('N04','Tieu hoa','Thuoc da day, tieu hoa'),
('N05','Ho hap','Thuoc ho, long dam');
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    2 |
+----------------------+
```

_d) Doi gia tri cot TenNhom thanh 'Tieu hoa - gan mat' o dong co MaNhom = 'N04'_

```sql
UPDATE NhomThuoc
SET TenNhom = 'Tieu hoa - gan mat'
WHERE MaNhom = 'N04';
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```

_e) Xoa dong co MaNhom = 'N05' trong bang NhomThuoc_

```sql
DELETE FROM NhomThuoc
WHERE MaNhom = 'N05';
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```

_Don dep du lieu thu (de chay lai nhieu lan van giong nhau)_

```sql
DELETE FROM NhomThuoc WHERE MaNhom = 'N04';
```
Kết quả:
```
+----------------------+
| so_dong_bi_anh_huong |
+----------------------+
|                    1 |
+----------------------+
```


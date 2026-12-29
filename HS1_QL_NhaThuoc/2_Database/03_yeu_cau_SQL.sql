USE QL_NhaThuoc;
-- 1) Them / sua / xoa  (Thanh vien 1)
INSERT INTO Thuoc VALUES ('T04','Ibuprofen 400mg','Ibuprofen','Vien',2500,'N01','Cong ty D');
UPDATE Thuoc SET GiaBan = 2800 WHERE MaThuoc = 'T04';
DELETE FROM Thuoc WHERE MaThuoc = 'T04';

-- 2) Tim kiem theo ten / theo ngay  (Thanh vien 2)
SELECT * FROM Thuoc WHERE TenThuoc LIKE '%para%';
SELECT * FROM HoaDon WHERE NgayBan BETWEEN '2026-11-01' AND '2026-11-30';
SELECT * FROM LoThuoc WHERE HanDung <= DATE_ADD(CURDATE(), INTERVAL 90 DAY);  -- sap het han

-- 3) Sap xep theo ten / theo ngay  (Thanh vien 2)
SELECT * FROM Thuoc ORDER BY TenThuoc ASC;
SELECT * FROM HoaDon ORDER BY NgayBan DESC;

-- 4) Bao cao: tinh toan va thong ke  (Thanh vien 1)
SELECT h.MaHD, SUM(c.SoLuong * c.DonGia) AS TongTienTinhDuoc
FROM HoaDon h INNER JOIN CT_HoaDon c ON c.MaHD = h.MaHD GROUP BY h.MaHD;
SELECT NgayBan, SUM(TongTien) AS DoanhThu FROM HoaDon GROUP BY NgayBan;
SELECT t.TenThuoc, SUM(l.SoLuongTon) AS TonKho
FROM Thuoc t INNER JOIN LoThuoc l ON l.MaThuoc = t.MaThuoc GROUP BY t.TenThuoc;

-- 5) Cac cau DML theo slide: SELECT ... FROM ... WHERE ... ORDER BY ... INNER JOIN
-- Liet ke thuoc va ten nhom thuoc, chi lay thuoc gia > 1000, sap xep theo gia giam dan
SELECT t.TenThuoc, n.TenNhom, t.GiaBan
FROM Thuoc t INNER JOIN NhomThuoc n ON n.MaNhom = t.MaNhom
WHERE t.GiaBan > 1000
ORDER BY t.GiaBan DESC;
-- Chi tiet hoa don: ngay ban, ten thuoc, so luong
SELECT h.MaHD, h.NgayBan, t.TenThuoc, c.SoLuong
FROM HoaDon h INNER JOIN CT_HoaDon c ON c.MaHD = h.MaHD
              INNER JOIN LoThuoc l ON l.MaLo = c.MaLo
              INNER JOIN Thuoc t ON t.MaThuoc = l.MaThuoc
WHERE h.NgayBan >= '2026-11-01'
ORDER BY h.NgayBan, t.TenThuoc;

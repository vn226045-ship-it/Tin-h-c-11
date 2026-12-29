-- Cac cau SQL cho SQLITE ONLINE. Chay file 01 truoc. Nen chay TUNG CAU: boi den 1 cau roi bam RUN.
-- 1) Them / sua / xoa  (Thanh vien 1)
INSERT INTO Thuoc VALUES ('T04','Ibuprofen 400mg','Ibuprofen','Vien',2500,'N01','Cong ty D');
UPDATE Thuoc SET GiaBan = 2800 WHERE MaThuoc = 'T04';
DELETE FROM Thuoc WHERE MaThuoc = 'T04';

-- 2) Tim kiem theo ten / theo ngay  (Thanh vien 2)
SELECT * FROM Thuoc WHERE TenThuoc LIKE '%para%';
SELECT * FROM HoaDon WHERE NgayBan BETWEEN '2026-11-01' AND '2026-11-30';
SELECT * FROM LoThuoc WHERE HanDung <= date('now','+90 day');  -- sap het han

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

-- 6) Vi du mau theo slide (bang nhacsi/bannhac -> NhomThuoc/Thuoc)
-- a) Chon cot MaThuoc, TenThuoc cua cac thuoc co MaNhom = 'N01', sap xep theo ten
SELECT MaThuoc, TenThuoc
FROM Thuoc
WHERE MaNhom = 'N01'
ORDER BY TenThuoc;

-- b) Lien ket Thuoc voi NhomThuoc theo khoa MaNhom, lay TenThuoc va TenNhom
SELECT Thuoc.TenThuoc, NhomThuoc.TenNhom
FROM Thuoc INNER JOIN NhomThuoc
ON Thuoc.MaNhom = NhomThuoc.MaNhom;

-- c) Them hai dong moi vao bang NhomThuoc
INSERT INTO NhomThuoc VALUES
('N04','Tieu hoa','Thuoc da day, tieu hoa'),
('N05','Ho hap','Thuoc ho, long dam');

-- d) Doi gia tri cot TenNhom thanh 'Tieu hoa - gan mat' o dong co MaNhom = 'N04'
UPDATE NhomThuoc
SET TenNhom = 'Tieu hoa - gan mat'
WHERE MaNhom = 'N04';

-- e) Xoa dong co MaNhom = 'N05' trong bang NhomThuoc
DELETE FROM NhomThuoc
WHERE MaNhom = 'N05';

-- Don dep du lieu thu (de chay lai nhieu lan van giong nhau)
DELETE FROM NhomThuoc WHERE MaNhom = 'N04';

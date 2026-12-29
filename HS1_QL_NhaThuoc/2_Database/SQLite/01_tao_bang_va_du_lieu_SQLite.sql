-- QL_NhaThuoc cho SQLITE ONLINE (https://sqliteonline.com)
-- Dan TOAN BO file nay vao o soan thao roi bam nut RUN (hinh tam giac xanh). Chay lai bao nhieu lan cung duoc.
PRAGMA foreign_keys = ON;   -- bat kiem tra khoa ngoai (SQLite mac dinh tat)
DROP TABLE IF EXISTS GhiChu;
DROP TABLE IF EXISTS CT_HoaDon;
DROP TABLE IF EXISTS HoaDon;
DROP TABLE IF EXISTS CT_PhieuNhap;
DROP TABLE IF EXISTS PhieuNhap;
DROP TABLE IF EXISTS NhaCungCap;
DROP TABLE IF EXISTS NhanVien;
DROP TABLE IF EXISTS KhachHang;
DROP TABLE IF EXISTS LoThuoc;
DROP TABLE IF EXISTS Thuoc;
DROP TABLE IF EXISTS NhomThuoc;

-- Ten khong dau, khong khoang trang; kieu FK trung kieu PK.

-- Thanh vien 1: Nguyen Viet Hung
CREATE TABLE NhomThuoc (
  MaNhom VARCHAR(10) PRIMARY KEY,
  TenNhom VARCHAR(50) NOT NULL,
  MoTa VARCHAR(100)
);
CREATE TABLE Thuoc (
  MaThuoc VARCHAR(10) PRIMARY KEY,
  TenThuoc VARCHAR(100) NOT NULL,
  HoatChat VARCHAR(100),
  DonViTinh VARCHAR(20),
  GiaBan DECIMAL(12,0) NOT NULL CHECK (GiaBan >= 0),
  MaNhom VARCHAR(10) NOT NULL,
  NhaSanXuat VARCHAR(100),
  FOREIGN KEY (MaNhom) REFERENCES NhomThuoc(MaNhom)
);
CREATE TABLE LoThuoc (
  MaLo VARCHAR(10) PRIMARY KEY,
  MaThuoc VARCHAR(10) NOT NULL,
  SoLo VARCHAR(30) NOT NULL,
  NgaySanXuat DATE,
  HanDung DATE NOT NULL,
  SoLuongTon INT NOT NULL DEFAULT 0 CHECK (SoLuongTon >= 0),
  FOREIGN KEY (MaThuoc) REFERENCES Thuoc(MaThuoc)
);

-- Thanh vien 3 (NhanVien duoc PhieuNhap dung nen tao truoc)
CREATE TABLE KhachHang (
  MaKH VARCHAR(10) PRIMARY KEY,
  HoTen VARCHAR(50) NOT NULL,
  DienThoai VARCHAR(15),
  DiaChi VARCHAR(150)
);
CREATE TABLE NhanVien (
  MaNV VARCHAR(10) PRIMARY KEY,
  HoTen VARCHAR(50) NOT NULL,
  CCCD CHAR(12) UNIQUE,
  NgaySinh DATE,
  GioiTinh VARCHAR(5),
  ChucVu VARCHAR(30)
);

-- Thanh vien 2: Nhu Dinh Thi
CREATE TABLE NhaCungCap (
  MaNCC VARCHAR(10) PRIMARY KEY,
  TenNCC VARCHAR(100) NOT NULL,
  DienThoai VARCHAR(15),
  DiaChi VARCHAR(150),
  CongNo DECIMAL(12,0) NOT NULL DEFAULT 0
);
CREATE TABLE PhieuNhap (
  MaPhieuNhap VARCHAR(10) PRIMARY KEY,
  NgayNhap DATE NOT NULL,
  MaNCC VARCHAR(10) NOT NULL,
  MaNV VARCHAR(10) NOT NULL,
  TongTien DECIMAL(12,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (MaNCC) REFERENCES NhaCungCap(MaNCC),
  FOREIGN KEY (MaNV) REFERENCES NhanVien(MaNV)
);
CREATE TABLE CT_PhieuNhap (
  MaPhieuNhap VARCHAR(10),
  MaLo VARCHAR(10),
  SoLuong INT NOT NULL CHECK (SoLuong > 0),
  GiaNhap DECIMAL(12,0) NOT NULL,
  PRIMARY KEY (MaPhieuNhap, MaLo),
  FOREIGN KEY (MaPhieuNhap) REFERENCES PhieuNhap(MaPhieuNhap),
  FOREIGN KEY (MaLo) REFERENCES LoThuoc(MaLo)
);

-- Thanh vien 3: Ho Huu Nguyen Anh
CREATE TABLE HoaDon (
  MaHD VARCHAR(10) PRIMARY KEY,
  NgayBan DATE NOT NULL,
  MaKH VARCHAR(10),
  MaNV VARCHAR(10) NOT NULL,
  TongTien DECIMAL(12,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (MaKH) REFERENCES KhachHang(MaKH),
  FOREIGN KEY (MaNV) REFERENCES NhanVien(MaNV)
);
CREATE TABLE CT_HoaDon (
  MaHD VARCHAR(10),
  MaLo VARCHAR(10),
  SoLuong INT NOT NULL CHECK (SoLuong > 0),
  DonGia DECIMAL(12,0) NOT NULL,
  PRIMARY KEY (MaHD, MaLo),
  FOREIGN KEY (MaHD) REFERENCES HoaDon(MaHD),
  FOREIGN KEY (MaLo) REFERENCES LoThuoc(MaLo)
);

-- Vi du theo slide DDL. LUU Y: SQLite KHONG ho tro "ALTER TABLE ... ADD PRIMARY KEY"
-- (MySQL thi co, xem ../01_tao_bang.sql). Voi SQLite, khoa chinh/khoa ngoai phai khai bao ngay khi CREATE TABLE:
CREATE TABLE GhiChu (
    MaGC CHAR(4) PRIMARY KEY,
    MaThuoc CHAR(4),
    NoiDung VARCHAR(128),
    FOREIGN KEY (MaThuoc) REFERENCES Thuoc(MaThuoc)
);
-- Them cot moi bang ALTER TABLE (SQLite co ho tro lenh nay):
ALTER TABLE GhiChu ADD COLUMN NgayGhi DATE;

-- Du lieu mau (gia lap, khong phai du lieu that)
INSERT INTO NhomThuoc VALUES ('N01','Giam dau - ha sot','Thuoc giam dau, ha sot'),('N02','Khang sinh','Thuoc ke don'),('N03','Vitamin','Thuc pham chuc nang');
INSERT INTO Thuoc VALUES
('T01','Paracetamol 500mg','Paracetamol','Vien',1500,'N01','Cong ty A'),
('T02','Amoxicillin 500mg','Amoxicillin','Vien',3000,'N02','Cong ty B'),
('T03','Vitamin C 1000mg','Acid ascorbic','Vien',2000,'N03','Cong ty C');
INSERT INTO LoThuoc VALUES
('L01','T01','LO2501','2025-01-10','2027-01-10',500),
('L02','T02','LO2502','2025-03-01','2026-12-15',200),
('L03','T03','LO2503','2025-05-20','2026-06-30',300);
INSERT INTO KhachHang VALUES ('K01','Nguyen Van A','0900000001','Quan 1, TP.HCM'),('K02','Tran Thi B','0900000002','Quan 3, TP.HCM');
INSERT INTO NhanVien VALUES ('NV01','Le Van C','079108123456','2008-05-01','Nam','Duoc si'),('NV02','Pham Thi D','079308654321','2008-09-09','Nu','Thu ngan');
INSERT INTO NhaCungCap VALUES ('C01','Cong ty Duoc A','0281111111','TP.HCM',0),('C02','Cong ty Duoc B','0282222222','Ha Noi',1000000);
INSERT INTO PhieuNhap VALUES ('PN01','2026-11-01','C01','NV01',750000),('PN02','2026-11-10','C02','NV01',600000);
INSERT INTO CT_PhieuNhap VALUES ('PN01','L01',500,1000),('PN01','L03',250,1000),('PN02','L02',200,3000);
INSERT INTO HoaDon VALUES ('HD01','2026-11-20','K01','NV02',7500),('HD02','2026-11-21','K02','NV02',6000);
INSERT INTO CT_HoaDon VALUES ('HD01','L01',5,1500),('HD02','L02',2,3000);

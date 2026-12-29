# Từ điển dữ liệu — CSDL QL_NhaThuoc

Sinh tự động từ CSDL thật sau khi chạy `01_tao_bang.sql` + `02_du_lieu_mau.sql`.
Gồm **11 bảng**. Mỗi bảng = một *table*; mỗi dòng dữ liệu trong bảng = một *record* (theo bảng phấn).
Quy ước: tên bảng/trường không dấu, không khoảng trắng. PK = khóa chính, FK = khóa ngoại.

## Danh sách bảng

| Bảng | Ý nghĩa | Số record mẫu |
|---|---|---|
| `CT_HoaDon` | Chi tiết hóa đơn: bán lô nào, bao nhiêu, đơn giá | 2 |
| `CT_PhieuNhap` | Chi tiết phiếu nhập: lô nào, bao nhiêu, giá nhập | 3 |
| `GhiChu` | Bảng ví dụ minh họa lệnh ALTER TABLE ADD PRIMARY KEY / FOREIGN KEY theo slide | 0 |
| `HoaDon` | Hóa đơn bán hàng | 2 |
| `KhachHang` | Khách mua thuốc | 2 |
| `LoThuoc` | Lô thuốc nhập về: số lượng tồn, hạn dùng (quản lý FEFO: hết hạn trước xuất trước) | 3 |
| `NhaCungCap` | Nhà cung cấp thuốc, có công nợ phải trả | 2 |
| `NhanVien` | Nhân viên bán hàng / nhập hàng | 2 |
| `NhomThuoc` | Nhóm (loại) thuốc, ví dụ giảm đau, kháng sinh, vitamin | 3 |
| `PhieuNhap` | Phiếu nhập hàng từ nhà cung cấp | 2 |
| `Thuoc` | Danh mục thuốc: tên, hoạt chất, đơn vị, giá bán, thuộc nhóm nào | 3 |

## Bảng `CT_HoaDon`
Chi tiết hóa đơn: bán lô nào, bao nhiêu, đơn giá

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaHD` | varchar(10) | không | PK, FK |  | → HoaDon(MaHD) |
| `MaLo` | varchar(10) | không | PK, FK |  | → LoThuoc(MaLo) |
| `SoLuong` | int(11) | không |  |  |  |
| `DonGia` | decimal(12,0) | không |  |  |  |

CHECK: ``SoLuong` > 0`

## Bảng `CT_PhieuNhap`
Chi tiết phiếu nhập: lô nào, bao nhiêu, giá nhập

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaPhieuNhap` | varchar(10) | không | PK, FK |  | → PhieuNhap(MaPhieuNhap) |
| `MaLo` | varchar(10) | không | PK, FK |  | → LoThuoc(MaLo) |
| `SoLuong` | int(11) | không |  |  |  |
| `GiaNhap` | decimal(12,0) | không |  |  |  |

CHECK: ``SoLuong` > 0`

## Bảng `GhiChu`
Bảng ví dụ minh họa lệnh ALTER TABLE ADD PRIMARY KEY / FOREIGN KEY theo slide

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaGC` | char(4) | không | PK |  |  |
| `MaThuoc` | char(4) | có | FK | NULL | → Thuoc(MaThuoc) |
| `NoiDung` | varchar(128) | có |  | NULL |  |

## Bảng `HoaDon`
Hóa đơn bán hàng

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaHD` | varchar(10) | không | PK |  |  |
| `NgayBan` | date | không |  |  |  |
| `MaKH` | varchar(10) | có | FK | NULL | → KhachHang(MaKH) |
| `MaNV` | varchar(10) | không | FK |  | → NhanVien(MaNV) |
| `TongTien` | decimal(12,0) | không |  | 0 |  |

## Bảng `KhachHang`
Khách mua thuốc

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaKH` | varchar(10) | không | PK |  |  |
| `HoTen` | varchar(50) | không |  |  |  |
| `DienThoai` | varchar(15) | có |  | NULL |  |
| `DiaChi` | varchar(150) | có |  | NULL |  |

## Bảng `LoThuoc`
Lô thuốc nhập về: số lượng tồn, hạn dùng (quản lý FEFO: hết hạn trước xuất trước)

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaLo` | varchar(10) | không | PK |  |  |
| `MaThuoc` | varchar(10) | không | FK |  | → Thuoc(MaThuoc) |
| `SoLo` | varchar(30) | không |  |  |  |
| `NgaySanXuat` | date | có |  | NULL |  |
| `HanDung` | date | không |  |  |  |
| `SoLuongTon` | int(11) | không |  | 0 |  |

CHECK: ``SoLuongTon` >= 0`

## Bảng `NhaCungCap`
Nhà cung cấp thuốc, có công nợ phải trả

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaNCC` | varchar(10) | không | PK |  |  |
| `TenNCC` | varchar(100) | không |  |  |  |
| `DienThoai` | varchar(15) | có |  | NULL |  |
| `DiaChi` | varchar(150) | có |  | NULL |  |
| `CongNo` | decimal(12,0) | không |  | 0 |  |

## Bảng `NhanVien`
Nhân viên bán hàng / nhập hàng

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaNV` | varchar(10) | không | PK |  |  |
| `HoTen` | varchar(50) | không |  |  |  |
| `CCCD` | char(12) | có |  | NULL |  |
| `NgaySinh` | date | có |  | NULL |  |
| `GioiTinh` | varchar(5) | có |  | NULL |  |
| `ChucVu` | varchar(30) | có |  | NULL |  |

## Bảng `NhomThuoc`
Nhóm (loại) thuốc, ví dụ giảm đau, kháng sinh, vitamin

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaNhom` | varchar(10) | không | PK |  |  |
| `TenNhom` | varchar(50) | không |  |  |  |
| `MoTa` | varchar(100) | có |  | NULL |  |

## Bảng `PhieuNhap`
Phiếu nhập hàng từ nhà cung cấp

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaPhieuNhap` | varchar(10) | không | PK |  |  |
| `NgayNhap` | date | không |  |  |  |
| `MaNCC` | varchar(10) | không | FK |  | → NhaCungCap(MaNCC) |
| `MaNV` | varchar(10) | không | FK |  | → NhanVien(MaNV) |
| `TongTien` | decimal(12,0) | không |  | 0 |  |

## Bảng `Thuoc`
Danh mục thuốc: tên, hoạt chất, đơn vị, giá bán, thuộc nhóm nào

| Trường | Kiểu dữ liệu | Cho phép trống | Khóa | Mặc định | Tham chiếu |
|---|---|---|---|---|---|
| `MaThuoc` | varchar(10) | không | PK |  |  |
| `TenThuoc` | varchar(100) | không |  |  |  |
| `HoatChat` | varchar(100) | có |  | NULL |  |
| `DonViTinh` | varchar(20) | có |  | NULL |  |
| `GiaBan` | decimal(12,0) | không |  |  |  |
| `MaNhom` | varchar(10) | không | FK |  | → NhomThuoc(MaNhom) |
| `NhaSanXuat` | varchar(100) | có |  | NULL |  |

CHECK: ``GiaBan` >= 0`

<?php
// Cau hinh ket noi MySQL (XAMPP mac dinh: root, khong mat khau)
define('DB_HOST', getenv('DB_HOST') !== false ? getenv('DB_HOST') : '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_NAME', getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'QL_NhaThuoc');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

// Mo ta 8 bang quan ly chung (CT_* quan ly trong trang Ban hang / Nhap hang)
// type: text | number | date | select (fk = bang, show = cot hien thi)
const TABLES = [
  'NhomThuoc' => ['title'=>'Nhóm thuốc','owner'=>'Hùng','pk'=>'MaNhom','search'=>'TenNhom','date'=>null,
    'cols'=>['MaNhom'=>['Mã nhóm','text'],'TenNhom'=>['Tên nhóm','text'],'MoTa'=>['Mô tả','text']]],
  'Thuoc' => ['title'=>'Thuốc','owner'=>'Hùng','pk'=>'MaThuoc','search'=>'TenThuoc','date'=>null,
    'cols'=>['MaThuoc'=>['Mã thuốc','text'],'TenThuoc'=>['Tên thuốc','text'],'HoatChat'=>['Hoạt chất','text'],
      'DonViTinh'=>['Đơn vị tính','text'],'GiaBan'=>['Giá bán','number'],
      'MaNhom'=>['Nhóm','select','NhomThuoc','TenNhom'],'NhaSanXuat'=>['Nhà sản xuất','text']]],
  'LoThuoc' => ['title'=>'Lô thuốc','owner'=>'Hùng','pk'=>'MaLo','search'=>'SoLo','date'=>'HanDung',
    'cols'=>['MaLo'=>['Mã lô','text'],'MaThuoc'=>['Thuốc','select','Thuoc','TenThuoc'],'SoLo'=>['Số lô','text'],
      'NgaySanXuat'=>['Ngày SX','date'],'HanDung'=>['Hạn dùng','date'],'SoLuongTon'=>['Tồn kho','number']]],
  'NhaCungCap' => ['title'=>'Nhà cung cấp','owner'=>'Thi','pk'=>'MaNCC','search'=>'TenNCC','date'=>null,
    'cols'=>['MaNCC'=>['Mã NCC','text'],'TenNCC'=>['Tên NCC','text'],'DienThoai'=>['Điện thoại','text'],
      'DiaChi'=>['Địa chỉ','text'],'CongNo'=>['Công nợ','number']]],
  'KhachHang' => ['title'=>'Khách hàng','owner'=>'Nguyên Anh','pk'=>'MaKH','search'=>'HoTen','date'=>null,
    'cols'=>['MaKH'=>['Mã KH','text'],'HoTen'=>['Họ tên','text'],'DienThoai'=>['Điện thoại','text'],'DiaChi'=>['Địa chỉ','text']]],
  'NhanVien' => ['title'=>'Nhân viên','owner'=>'Nguyên Anh','pk'=>'MaNV','search'=>'HoTen','date'=>'NgaySinh',
    'cols'=>['MaNV'=>['Mã NV','text'],'HoTen'=>['Họ tên','text'],'CCCD'=>['CCCD (12 số)','text'],
      'NgaySinh'=>['Ngày sinh','date'],'GioiTinh'=>['Giới tính','text'],'ChucVu'=>['Chức vụ','text']]],
];

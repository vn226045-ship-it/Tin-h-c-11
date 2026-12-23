<?php require 'lib.php'; head('Trang chủ');
$n = fn($t) => db()->query("SELECT COUNT(*) FROM $t")->fetchColumn();
echo '<div class="cards">';
foreach (['Thuoc'=>'Thuốc','LoThuoc'=>'Lô thuốc','KhachHang'=>'Khách hàng','HoaDon'=>'Hóa đơn','PhieuNhap'=>'Phiếu nhập'] as $t=>$l)
  echo '<div class="card">'.$l.'<b>'.$n($t).'</b></div>';
$dt = db()->query("SELECT COALESCE(SUM(TongTien),0) FROM HoaDon")->fetchColumn();
echo '<div class="card">Doanh thu<b>'.money($dt).'</b></div></div>';
echo '<p>Chọn chức năng ở thanh menu: quản lý danh mục (thêm/sửa/xóa, tìm kiếm, sắp xếp), nhập hàng, bán hàng và báo cáo.</p>';
foot();

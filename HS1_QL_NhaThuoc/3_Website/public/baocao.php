<?php require 'lib.php'; head('Báo cáo');
function tbl(string $title, string $sql, array $heads, array $money = []): void {
  echo '<h2>'.h($title).'</h2><table><tr>'; foreach ($heads as $x) echo '<th>'.h($x).'</th>'; echo '</tr>';
  $n = 0;
  foreach (db()->query($sql) as $r) { $n++; echo '<tr'.(isset($r['_cls'])?' class="'.$r['_cls'].'"':'').'>';
    foreach ($r as $k=>$v) if ($k !== '_cls') echo '<td>'.h(in_array($k,$money)?money($v):$v).'</td>'; echo '</tr>'; }
  if (!$n) echo '<tr><td colspan="'.count($heads).'">Không có dữ liệu.</td></tr>'; echo '</table>';
}
tbl('Doanh thu theo ngày', "SELECT NgayBan, SUM(TongTien) AS DoanhThu FROM HoaDon GROUP BY NgayBan ORDER BY NgayBan DESC", ['Ngày','Doanh thu'], ['DoanhThu']);
tbl('Tồn kho theo thuốc', "SELECT t.MaThuoc, t.TenThuoc, COALESCE(SUM(l.SoLuongTon),0) AS TonKho FROM Thuoc t LEFT JOIN LoThuoc l USING(MaThuoc) GROUP BY t.MaThuoc, t.TenThuoc ORDER BY t.TenThuoc", ['Mã','Tên thuốc','Tồn kho']);
tbl('Lô sắp hết hạn (≤ 90 ngày) hoặc đã hết hạn — dùng lô hết hạn sớm trước (FEFO)', "SELECT l.MaLo, t.TenThuoc, l.HanDung, l.SoLuongTon, IF(l.HanDung < CURDATE(),'bad','warn') AS _cls FROM LoThuoc l JOIN Thuoc t USING(MaThuoc) WHERE l.SoLuongTon > 0 AND l.HanDung <= DATE_ADD(CURDATE(), INTERVAL 90 DAY) ORDER BY l.HanDung", ['Mã lô','Thuốc','Hạn dùng','Tồn']);
tbl('Công nợ nhà cung cấp', "SELECT MaNCC, TenNCC, CongNo FROM NhaCungCap WHERE CongNo > 0 ORDER BY CongNo DESC", ['Mã','Nhà cung cấp','Công nợ'], ['CongNo']);
tbl('Thuốc bán chạy', "SELECT t.TenThuoc, SUM(c.SoLuong) AS DaBan FROM CT_HoaDon c JOIN LoThuoc l USING(MaLo) JOIN Thuoc t USING(MaThuoc) GROUP BY t.TenThuoc ORDER BY DaBan DESC", ['Thuốc','Đã bán']);
foot();

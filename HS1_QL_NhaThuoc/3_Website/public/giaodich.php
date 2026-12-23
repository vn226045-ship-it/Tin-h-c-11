<?php
// Nhap hang (PhieuNhap + CT_PhieuNhap) va Ban hang (HoaDon + CT_HoaDon)
require 'lib.php'; $loai = ($_GET['loai'] ?? 'ban') === 'nhap' ? 'nhap' : 'ban';
$C = $loai === 'nhap'
  ? ['title'=>'Nhập hàng','head'=>'PhieuNhap','det'=>'CT_PhieuNhap','id'=>'MaPhieuNhap','date'=>'NgayNhap','price'=>'GiaNhap','sign'=>'+']
  : ['title'=>'Bán hàng','head'=>'HoaDon','det'=>'CT_HoaDon','id'=>'MaHD','date'=>'NgayBan','price'=>'DonGia','sign'=>'-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pdo = db();
  try {
    $pdo->beginTransaction();
    $ma = trim($_POST['ma']); $lo = $_POST['lo'] ?? []; $sl = $_POST['sl'] ?? []; $gia = $_POST['gia'] ?? [];
    if ($ma === '') throw new Exception('Nhập mã chứng từ.');
    $lines = [];
    foreach ($lo as $i=>$l) if ($l !== '' && (int)$sl[$i] > 0) $lines[] = [$l, (int)$sl[$i], (float)$gia[$i]];
    if (!$lines) throw new Exception('Cần ít nhất 1 dòng hàng.');
    $tong = array_sum(array_map(fn($x)=>$x[1]*$x[2], $lines));
    if ($loai === 'nhap') {
      $pdo->prepare("INSERT INTO PhieuNhap (MaPhieuNhap,NgayNhap,MaNCC,MaNV,TongTien) VALUES (?,?,?,?,?)")
          ->execute([$ma, $_POST['ngay'], $_POST['ncc'], $_POST['nv'], $tong]);
      $pdo->prepare("UPDATE NhaCungCap SET CongNo = CongNo + ? WHERE MaNCC = ?")->execute([$tong, $_POST['ncc']]);
    } else {
      $pdo->prepare("INSERT INTO HoaDon (MaHD,NgayBan,MaKH,MaNV,TongTien) VALUES (?,?,?,?,?)")
          ->execute([$ma, $_POST['ngay'], $_POST['kh'] ?: null, $_POST['nv'], $tong]);
    }
    foreach ($lines as [$l,$q,$g]) {
      $pdo->prepare("INSERT INTO {$C['det']} ({$C['id']},MaLo,SoLuong,{$C['price']}) VALUES (?,?,?,?)")->execute([$ma,$l,$q,$g]);
      if ($loai === 'ban') {
        $u = $pdo->prepare("UPDATE LoThuoc SET SoLuongTon = SoLuongTon - ? WHERE MaLo = ? AND SoLuongTon >= ?");
        $u->execute([$q,$l,$q]);
        if ($u->rowCount() === 0) throw new Exception("Lô $l không đủ tồn kho.");
      } else {
        $pdo->prepare("UPDATE LoThuoc SET SoLuongTon = SoLuongTon + ? WHERE MaLo = ?")->execute([$q,$l]);
      }
    }
    $pdo->commit(); flash('Đã lưu '.$ma.', tổng '.money($tong).'. Tồn kho đã cập nhật.');
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $c = $e instanceof PDOException ? ($e->errorInfo[1] ?? 0) : 0;
    flash($c == 1062 ? 'Mã chứng từ bị trùng.' : ($e instanceof PDOException ? 'Lỗi dữ liệu: '.$e->getMessage() : $e->getMessage()), 'err');
  }
  header('Location: giaodich.php?loai='.$loai); exit;
}

head($C['title']);
$loOpts = '<option value="">-- chọn lô --</option>';
foreach (db()->query("SELECT l.MaLo, t.TenThuoc, l.SoLo, l.HanDung, l.SoLuongTon, t.GiaBan FROM LoThuoc l JOIN Thuoc t USING(MaThuoc) ORDER BY t.TenThuoc, l.HanDung") as $r)
  $loOpts .= '<option value="'.h($r['MaLo']).'" data-gia="'.h($r['GiaBan']).'">'.h("{$r['MaLo']} – {$r['TenThuoc']} (lô {$r['SoLo']}, HSD {$r['HanDung']}, tồn {$r['SoLuongTon']})").'</option>';
echo '<form method="post"><div class="bar">Mã: <input name="ma" required> Ngày: <input type="date" name="ngay" value="'.date('Y-m-d').'" required> ';
if ($loai === 'nhap') echo 'NCC: <select name="ncc" required>'.opts('NhaCungCap','TenNCC').'</select> ';
else echo 'Khách: <select name="kh"><option value="">Khách lẻ</option>'.opts('KhachHang','HoTen').'</select> ';
echo 'Nhân viên: <select name="nv" required>'.opts('NhanVien','HoTen').'</select></div>';
echo '<table><tr><th>Lô thuốc</th><th>Số lượng</th><th>'.($loai==='nhap'?'Giá nhập':'Đơn giá').'</th></tr>';
for ($i=0; $i<5; $i++)
  echo '<tr><td><select name="lo[]" onchange="var g=this.selectedOptions[0].dataset.gia;if(g)this.closest(\'tr\').querySelector(\'[name=\\\'gia[]\\\']\').value=g">'.$loOpts.'</select></td>'
     . '<td><input type="number" min="0" name="sl[]"></td><td><input type="number" min="0" name="gia[]"></td></tr>';
echo '</table><button>Lưu '.($loai==='nhap'?'phiếu nhập':'hóa đơn').'</button></form>';
echo '<h2>Danh sách '.($loai==='nhap'?'phiếu nhập':'hóa đơn').'</h2>';
$from = $_GET['from'] ?? ''; $to = $_GET['to'] ?? ''; $dir = (($_GET['dir'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
$w = []; $a = [];
if ($from !== '') { $w[] = "{$C['date']} >= ?"; $a[] = $from; } if ($to !== '') { $w[] = "{$C['date']} <= ?"; $a[] = $to; }
echo '<form class="bar" method="get"><input type="hidden" name="loai" value="'.$loai.'">Từ <input type="date" name="from" value="'.h($from).'"> đến <input type="date" name="to" value="'.h($to).'"> '
   . '<select name="dir"><option value="desc">Mới nhất trước</option><option value="asc"'.($dir==='ASC'?' selected':'').'>Cũ nhất trước</option></select> <button>Lọc</button></form>';
$s = db()->prepare("SELECT * FROM {$C['head']}".($w?' WHERE '.implode(' AND ',$w):'')." ORDER BY {$C['date']} $dir, {$C['id']}"); $s->execute($a);
echo '<table><tr><th>Mã</th><th>Ngày</th><th>Đối tác</th><th>Nhân viên</th><th>Tổng tiền</th><th>Chi tiết</th></tr>';
$d = db()->prepare("SELECT t.TenThuoc, c.SoLuong, c.{$C['price']} AS g FROM {$C['det']} c JOIN LoThuoc l USING(MaLo) JOIN Thuoc t USING(MaThuoc) WHERE c.{$C['id']} = ?");
foreach ($s as $r) {
  $d->execute([$r[$C['id']]]);
  $ct = implode('; ', array_map(fn($x)=>h($x['TenThuoc']).' ×'.$x['SoLuong'].' @'.money($x['g']), $d->fetchAll()));
  echo '<tr><td>'.h($r[$C['id']]).'</td><td>'.h($r[$C['date']]).'</td><td>'.h($r['MaNCC'] ?? $r['MaKH'] ?? 'Khách lẻ').'</td><td>'.h($r['MaNV']).'</td><td>'.money($r['TongTien']).'</td><td>'.$ct.'</td></tr>';
}
echo '</table>'; foot();

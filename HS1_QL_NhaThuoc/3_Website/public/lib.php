<?php
require __DIR__.'/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
function db(): PDO {
  static $p = null;
  if (!$p) {
    $p = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
      [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
  }
  return $p;
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return number_format((float)$n, 0, ',', '.').' đ'; }
function flash(string $m = null, string $type = 'ok') {
  if ($m !== null) { $_SESSION['flash'] = [$m, $type]; return; }
  $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
  return $f ? '<div class="msg '.$f[1].'">'.h($f[0]).'</div>' : '';
}
function head(string $title): void {
  echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
     . '<title>'.h($title).' – QL Nhà thuốc</title><link rel="stylesheet" href="style.css"></head><body>'
     . '<header><b>💊 QL_NhaThuoc</b><nav><a href="index.php">Trang chủ</a>';
  foreach (TABLES as $k=>$t) echo '<a href="list.php?t='.$k.'">'.h($t['title']).'</a>';
  echo '<a href="giaodich.php?loai=nhap">Nhập hàng</a><a href="giaodich.php?loai=ban">Bán hàng</a><a href="baocao.php">Báo cáo</a></nav></header><main>'
     . flash() . '<h1>'.h($title).'</h1>';
}
function foot(): void { echo '</main><footer>Nhóm: Nguyễn Việt Hùng · Nhữ Đình Thi · Hồ Hữu Nguyên Anh</footer></body></html>'; }
function opts(string $table, string $show, $sel = null): string {
  $pk = TABLES[$table]['pk'] ?? null;
  if (!$pk) $pk = ['Thuoc'=>'MaThuoc'][$table];
  $o = '';
  foreach (db()->query("SELECT $pk AS k, $show AS s FROM $table ORDER BY $show") as $r)
    $o .= '<option value="'.h($r['k']).'"'.($r['k']==$sel?' selected':'').'>'.h($r['k'].' – '.$r['s']).'</option>';
  return $o;
}

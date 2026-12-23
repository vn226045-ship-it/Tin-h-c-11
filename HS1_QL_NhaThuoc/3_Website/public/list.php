<?php
require 'lib.php';
$t = $_GET['t'] ?? ''; if (!isset(TABLES[$t])) { http_response_code(404); exit('Bảng không tồn tại'); }
$m = TABLES[$t]; $pk = $m['pk']; $cols = $m['cols'];

// ---- Xử lý lưu / xóa (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    if (($_POST['act'] ?? '') === 'delete') {
      db()->prepare("DELETE FROM $t WHERE $pk = ?")->execute([$_POST['id']]);
      flash('Đã xóa.');
    } else {
      $vals = []; foreach ($cols as $c=>$d) { $v = trim($_POST[$c] ?? ''); $vals[$c] = ($v === '' ? null : $v); }
      if (($_POST['act'] ?? '') === 'update') {
        $set = []; $args = [];
        foreach ($vals as $c=>$v) if ($c !== $pk) { $set[] = "$c = ?"; $args[] = $v; }
        $args[] = $_POST['id'];
        db()->prepare("UPDATE $t SET ".implode(',', $set)." WHERE $pk = ?")->execute($args);
        flash('Đã cập nhật.');
      } else {
        $names = array_keys($vals);
        db()->prepare("INSERT INTO $t (".implode(',', $names).") VALUES (".implode(',', array_fill(0, count($names), '?')).")")
          ->execute(array_values($vals));
        flash('Đã thêm mới.');
      }
    }
  } catch (PDOException $e) {
    $code = $e->errorInfo[1] ?? 0;
    flash($code == 1451 ? 'Không xóa được: dữ liệu đang được dùng ở bảng khác.'
        : ($code == 1062 ? 'Mã bị trùng.' : ($code == 1452 ? 'Khóa ngoại không hợp lệ.' : 'Lỗi: '.$e->getMessage())), 'err');
  }
  header('Location: list.php?t='.$t); exit;
}

head($m['title']);
$act = $_GET['act'] ?? '';

// ---- Form thêm / sửa ----
if ($act === 'new' || $act === 'edit') {
  $row = array_fill_keys(array_keys($cols), '');
  if ($act === 'edit') {
    $s = db()->prepare("SELECT * FROM $t WHERE $pk = ?"); $s->execute([$_GET['id'] ?? '']);
    $row = $s->fetch() ?: $row;
  }
  echo '<form class="grid" method="post"><input type="hidden" name="act" value="'.($act==='edit'?'update':'insert').'">'
     . '<input type="hidden" name="id" value="'.h($_GET['id'] ?? '').'">';
  foreach ($cols as $c=>$d) {
    echo '<label>'.h($d[0]).'</label>';
    $ro = ($c === $pk && $act === 'edit') ? ' readonly' : '';
    if ($d[1] === 'select') echo '<select name="'.$c.'" required><option value="">-- chọn --</option>'.opts($d[2], $d[3], $row[$c]).'</select>';
    else echo '<input name="'.$c.'" type="'.($d[1]==='number'?'number':($d[1]==='date'?'date':'text')).'" value="'.h($row[$c]).'"'.$ro.'>';
  }
  echo '<span></span><span><button>Lưu</button> <a class="btn gray" href="list.php?t='.$t.'">Hủy</a></span></form>';
  foot(); exit;
}

// ---- Danh sách: tìm kiếm + sắp xếp ----
$q = trim($_GET['q'] ?? ''); $from = $_GET['from'] ?? ''; $to = $_GET['to'] ?? '';
$sort = array_key_exists($_GET['sort'] ?? '', $cols) ? $_GET['sort'] : $pk;
$dir = (($_GET['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
$where = []; $args = [];
if ($q !== '') { $where[] = "{$m['search']} LIKE ?"; $args[] = "%$q%"; }
if ($m['date'] && $from !== '') { $where[] = "{$m['date']} >= ?"; $args[] = $from; }
if ($m['date'] && $to !== '') { $where[] = "{$m['date']} <= ?"; $args[] = $to; }
$sql = "SELECT * FROM $t".($where ? ' WHERE '.implode(' AND ', $where) : '')." ORDER BY $sort $dir";
$s = db()->prepare($sql); $s->execute($args); $rows = $s->fetchAll();

echo '<form class="bar" method="get"><input type="hidden" name="t" value="'.$t.'">'
   . 'Tìm theo '.h($cols[$m['search']][0]).': <input name="q" value="'.h($q).'">';
if ($m['date']) echo ' '.h($cols[$m['date']][0]).' từ <input type="date" name="from" value="'.h($from).'"> đến <input type="date" name="to" value="'.h($to).'">';
echo '<button>Tìm</button> <a class="btn gray" href="list.php?t='.$t.'">Xóa lọc</a> <a class="btn" href="list.php?t='.$t.'&act=new">+ Thêm mới</a></form>';

echo '<table><tr>';
foreach ($cols as $c=>$d) {
  $nd = ($sort === $c && $dir === 'ASC') ? 'desc' : 'asc';
  $qs = http_build_query(['t'=>$t,'q'=>$q,'from'=>$from,'to'=>$to,'sort'=>$c,'dir'=>$nd]);
  echo '<th><a href="list.php?'.$qs.'">'.h($d[0]).($sort===$c ? ($dir==='ASC'?' ▲':' ▼') : '').'</a></th>';
}
echo '<th>Thao tác</th></tr>';
foreach ($rows as $r) {
  echo '<tr>';
  foreach ($cols as $c=>$d) {
    $v = $r[$c];
    echo '<td>'.h(in_array($c, ['GiaBan','CongNo']) ? money($v) : $v).'</td>';
  }
  echo '<td><a class="btn" href="list.php?t='.$t.'&act=edit&id='.urlencode($r[$pk]).'">Sửa</a> '
     . '<form method="post" style="display:inline" onsubmit="return confirm(\'Xóa bản ghi này?\')">'
     . '<input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="'.h($r[$pk]).'"><button class="red btn">Xóa</button></form></td></tr>';
}
if (!$rows) echo '<tr><td colspan="'.(count($cols)+1).'">Không có dữ liệu.</td></tr>';
echo '</table><p>'.count($rows).' bản ghi.</p>';
foot();

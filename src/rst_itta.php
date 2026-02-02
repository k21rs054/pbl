<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
$rst_id = $_GET['rst_id'];
$m = $_GET['m'];
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM t_itta WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
$rs = $conn->query($sql);
// if (!$rs) die('エラー: ' . $conn->error);
$row = $rs->fetch_assoc();

$result = "";
if (isset($_POST['itta'])) {
  $result = "行った！";
  $sql = "INSERT INTO t_itta (user_id, rst_id) VALUES ('$user_id', $rst_id)";
  $rs = $conn->query($sql);
  if (!$rs)
    die('エラー: ' . $conn->error);
  header('Location: index.php?do=rst_detail&rst_id=' . $rst_id . '&m=' . $m . '');
} else if (isset($_POST['ittenai'])) {
  $result = "行ってない！";
  $sql = "DELETE FROM t_itta WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
  $rs = $conn->query($sql);
  if (!$rs)
    die('エラー: ' . $conn->error);
  header('Location: index.php?do=rst_detail&rst_id=' . $rst_id . '&m=' . $m . '');
}
echo $result;

echo '<table><tr><td>';
echo "<form action='?do=rst_detail&rst_id=" . $rst_id . "&m=" . $m . "' method='post'>";
if ($row) {
  echo '<button type="submit" name="ittenai" class="btn btn-info">行った！</button>';
} else {
  echo '<button type="submit" name="itta" class="btn btn-outline-info">行った！</button>';
}
echo '</form>';
echo '</td><td>';
echo '行った ! <font size="6"><strong>';
// クエリ
$sql = "SELECT COUNT(*) AS ittanum FROM t_itta WHERE rst_id='{$rst_id}'";
// クエリを実行
$rs = $conn->query($sql);
echo $rs->fetch_assoc()['ittanum'];
echo '</font></strong>人';
echo '</td></tr></table>';
?>
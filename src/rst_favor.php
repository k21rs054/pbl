<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
$rst_id = $_GET['rst_id'];
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM t_favorite WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
$rs = $conn->query($sql);
// if (!$rs) die('エラー: ' . $conn->error);
$row = $rs->fetch_assoc();

$dellike = "お気に入り解除&#9829;";
$addlike = "お気に入り&#9825;";
$result = "";
if (isset($_POST['addlike'])) {
  $result = "追加しました";
  $sql = "INSERT INTO t_favorite (user_id, rst_id) VALUES ('$user_id', $rst_id)";
  $rs = $conn->query($sql);
  if (!$rs)
    die('エラー: ' . $conn->error);
  header('Location: index.php?do=rst_detail&rst_id=' . $rst_id . '&m=' . $m . '');
  //$addlike = "お気に入り解除&#9829;";
} else if (isset($_POST['dellike'])) {
  $result = "解除しました";
  $sql = "DELETE FROM t_favorite WHERE user_id='{$user_id}' AND rst_id='{$rst_id}'";
  $rs = $conn->query($sql);
  if (!$rs)
    die('エラー: ' . $conn->error);
  header('Location: index.php?do=rst_detail&rst_id=' . $rst_id . '&m=' . $m . '');
  //$dellike = "お気に入り&#9825;";
}
//echo $result;

echo "<form action='?do=rst_detail&rst_id=" . $rst_id . "&m=" . $m . "' method='post'>";
if ($row) {
  echo '<button type="submit" name="dellike" class="btn btn-pink mt-1">' . $dellike . '</button>';
} else {
  echo '<button type="submit" name="addlike" class="btn btn-pink mt-1">' . $addlike . '</button>';
}
echo '</form>';
?>
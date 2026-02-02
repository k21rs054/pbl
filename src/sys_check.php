<?php
require_once('db_inc.php'); //データベースが必要なので読み込ませる
$u = $_POST['uid'];
$p = $_POST['pass'];
$sql = "SELECT * FROM t_user WHERE user_id= '{$u}'  AND password='{$p}'";
$rs = $conn->query($sql);
if (!$rs)
  die('エラー: ' . $conn->error);
$row = $rs->fetch_assoc();
if ($row) { //Login succeeded
  $_SESSION['user_id'] = $row['user_id'];
  $_SESSION['user_name'] = $row['user_name'];
  $_SESSION['user_nickname'] = $row['user_nickname'];
  $_SESSION['usertype_id'] = $row['usertype_id'];
  header('Location:index.php');
} else {
  echo '<script>alert("ログインに失敗しました");</script>';
  echo '<script>window.location.href="?do=sys_login";</script>'; // リダイレクト
  exit; // この行を追加してスクリプトの実行を終了する
}
?>
<h3>アカウント詳細</h3>
<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
} elseif ($_SESSION['usertype_id'] != 1) {
  die('<h3>エラー：この機能は管理者でないと利用できません</h3>');
}
//---ここまで--実行権限チェック---
require_once('db_inc.php');
$uid = $_GET['user_id'];     // ユーザIDでユーザを特定

$sql = "SELECT * FROM t_user WHERE user_id='{$uid}'";
$rs = $conn->query($sql);
if (!$rs)
  die('エラー: ' . $conn->error);


echo '<p><a class="btn btn-outline-secondary" href="?do=usr_list">戻る</a></p><br>';
echo '<table border=1 class="table table-hover">';
$row = $rs->fetch_assoc();
if ($row) {
  echo '<tr><th>氏名</th><td>' . $row['user_name'] . '</td></tr>';
  echo '<tr><th>ニックネーム</th><td>' . $row['user_nickname'] . '</td></tr>';
  echo '<tr><th>ID</th><td>' . $row['user_id'] . '</td></tr>';
  $codes = array('0' => '社員', '1' => '管理者');
  $i = $row['usertype_id'];     // 数字のユーザ種別を取得
  $user_id = $row['user_id'];
  $user_name = $row['user_name'];
  echo '<tr><th>ユーザ種別</th><td>' . $codes[$i] . '</td></tr>';
}
echo '</table>';

echo '<td><a class="btn btn-outline-primary" href="?do=usr_add&user_id=' . $user_id . '">編集</a></td> | <td><a class="btn btn-outline-danger" href="?do=usr_delete&user_id=' . $user_id . '&user_name=' . $user_name . '">削除</a></td>';

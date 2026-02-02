<h3>アカウント一覧</h3>
<?php
//---ここから--実行権限チェック---
if (!isset($_SESSION['usertype_id'])) {
  die('<h3>エラー：この機能はログインしないと利用できません</h3>');
} elseif ($_SESSION['usertype_id'] != 1) {
  die('<h3>エラー：この機能は管理者でないと利用できません</h3>');
}
//---ここまで--実行権限チェック---

require_once('db_inc.php');

$where = '1';
include('usr_search.php');

// 一覧するデータを検索するSQL
$sql = "SELECT * FROM t_user WHERE $where ORDER BY usertype_id, user_id";
$rs = $conn->query($sql);
if (!$rs)
  die('エラー: ' . $conn->error);
echo '<div style="text-align: right"><a class="btn btn-success" href="?do=usr_add" role="button">登録</a></div><br>';
echo '<table class="table table-bordered table-hover  table-striped">';
// まず、ヘッド部分（項目名）を出力
echo '<thead><tr><th>ユーザID</th><th>氏名</th><th>ニックネーム</th><th>ユーザ種別</th><th colspan="3">操作</th></tr></thead>';

// ユーザID（user_id）、ユーザ名(user_name)、ユーザ種別(usertype_id)を一覧表示
$row = $rs->fetch_assoc();
while ($row) {
  echo '<tr>';
  echo '<td>' . $row['user_id'] . '</td>';
  echo '<td>' . $row['user_name'] . '</td>';
  echo '<td>' . $row['user_nickname'] . '</td>';
  // echo '<td>' . $row['usertype_id']. '</td>';
  $codes = array('0' => '社員', '1' => '管理者');
  $i = $row['usertype_id'];     // 数字のユーザ種別をで取得
  echo '<td>' . $codes[$i] . '</td>'; // ユーザ種別名を出力
  $user_id = $row['user_id'];
  $user_name = $row['user_name'];
  echo '<td align="center"><a href="?do=usr_detail&user_id=' . $user_id . '" class="btn btn-info">詳細</a></td>';
  echo '<td align="center"><a href="?do=usr_add&user_id=' . $user_id . '" class="btn btn-primary">編集</a></td>';
  echo '<td align="center"><a href="?do=usr_delete&user_id=' . $user_id . '&user_name=' . $user_name . '" class="btn btn-danger">削除</a></td>';

  echo '</tr>';
  $row = $rs->fetch_assoc(); //次の行へ
}
echo '</table>';
